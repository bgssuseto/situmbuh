<?php

namespace App\Http\Controllers\Kader;

use App\Http\Controllers\Controller;
use App\Models\BirthRecord;
use App\Models\Child;
use App\Models\ChildMonitoringNote;
use App\Models\GrowthMeasurement;
use App\Models\Mother;
use App\Models\MotherEducation;
use App\Models\Occupation;
use App\Models\Pregnancy;
use App\Models\Puskesmas;
use App\Services\MachineLearningService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChildController extends Controller
{
    protected MachineLearningService $mlService;

    public function __construct(MachineLearningService $mlService)
    {
        $this->mlService = $mlService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Child::with([
            'mother.puskesmas',
            'pregnancy',
            'birthRecord',
            'latestPrediction',
            'growthMeasurements' => fn($q) => $q->orderBy('age_month', 'desc')->take(1)
        ]);

        // Scoped to Kader's Puskesmas
        if ($user && $user->isKader() && $user->puskesmas_id) {
            $query->whereHas('mother', fn($q) => $q->where('puskesmas_id', $user->puskesmas_id));
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhereHas('mother', fn($mq) => $mq->where('name', 'like', "%{$search}%"));
            });
        }

        $children = $query->latest()->get();

        return response()->json([
            'success' => true,
            'children' => $children,
            'puskesmas' => $user && $user->puskesmas ? $user->puskesmas : null,
        ]);
    }

    public function show($id)
    {
        $child = Child::with([
            'mother.education',
            'mother.occupation',
            'mother.puskesmas',
            'pregnancy',
            'birthRecord',
            'growthMeasurements' => fn($q) => $q->orderBy('age_month', 'asc'),
            'stuntingPredictions.model',
            'monitoringNotes.user'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'child' => $child,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'mother_name' => 'required|string|max:150',
            'mother_nik' => 'nullable|string|max:20',
            'puskesmas_id' => 'required|exists:puskesmas,id',
            'child_name' => 'required|string|max:150',
            'gender' => 'required|in:L,P',
            'birth_date' => 'required|date',
            'birth_weight_gram' => 'required|numeric|min:500|max:8000',
            'birth_length_cm' => 'required|numeric|min:20|max:70',
        ]);

        return DB::transaction(function() use ($request) {
            // 1. Create Mother
            $mother = Mother::create([
                'puskesmas_id' => $request->puskesmas_id,
                'nik' => $request->mother_nik,
                'name' => $request->mother_name,
                'age_at_registration' => $request->mother_age ?? 25,
            ]);

            // 2. Create Pregnancy
            $pregnancy = Pregnancy::create([
                'mother_id' => $mother->id,
                'pregnancy_number' => $request->pregnancy_number ?? 1,
                'lila_cm' => $request->lila_cm ?? 24.0,
                'anc_visits' => $request->anc_visits ?? 4,
                'gestational_age_weeks' => $request->gestational_age_weeks ?? 38,
            ]);

            // 3. Status BBLR < 2500 gram
            $isBblr = (float) $request->birth_weight_gram < 2500;

            // 4. Create Child
            $child = Child::create([
                'mother_id' => $mother->id,
                'pregnancy_id' => $pregnancy->id,
                'name' => $request->child_name,
                'gender' => $request->gender,
                'birth_date' => $request->birth_date,
                'birth_place' => $request->birth_place ?? 'Puskesmas',
                'bblr_status' => $isBblr,
            ]);

            // 5. Create Birth Record
            BirthRecord::create([
                'child_id' => $child->id,
                'birth_weight_gram' => $request->birth_weight_gram,
                'birth_length_cm' => $request->birth_length_cm,
                'birth_head_circumference_cm' => $request->birth_head_circumference_cm ?? 33.5,
                'gestational_age_weeks' => $pregnancy->gestational_age_weeks,
                'birth_date' => $request->birth_date,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data anak berhasil ditambahkan.',
                'child' => $child->load(['mother', 'birthRecord']),
            ], 201);
        });
    }

    public function storeMeasurement(Request $request, $childId)
    {
        $child = Child::findOrFail($childId);

        $request->validate([
            'measurement_date' => 'required|date',
            'age_month' => 'required|integer|min:0|max:72',
            'weight_kg' => 'required|numeric|min:1|max:40',
            'height_cm' => 'required|numeric|min:30|max:130',
        ]);

        $bmi = round((float) $request->weight_kg / (( (float) $request->height_cm / 100) ** 2), 2);

        $measurement = GrowthMeasurement::updateOrCreate(
            [
                'child_id' => $child->id,
                'age_month' => $request->age_month,
            ],
            [
                'recorded_by' => Auth::id(),
                'measurement_date' => $request->measurement_date,
                'weight_kg' => $request->weight_kg,
                'height_cm' => $request->height_cm,
                'head_circumference_cm' => $request->head_circumference_cm ?? null,
                'bmi' => $bmi,
                'measurement_source' => 'Posyandu',
                'notes' => $request->notes ?? 'Pengukuran bulanan kader',
            ]
        );

        // Automatically trigger Python ML prediction
        $prediction = $this->mlService->predictStuntingRisk($child, $measurement, Auth::id());

        // Trigger retraining asynchronously 
        // We use a small dispatch or just call it if not using queues. We'll call it directly.
        $this->mlService->triggerRetraining();

        return response()->json([
            'success' => true,
            'message' => 'Data pengukuran & prediksi stunting berhasil disimpan.',
            'measurement' => $measurement,
            'prediction' => $prediction,
        ]);
    }

    public function storeMonitoringNote(Request $request, $childId)
    {
        $child = Child::findOrFail($childId);

        $request->validate([
            'notes' => 'required|string',
            'intervention' => 'nullable|string',
        ]);

        $note = ChildMonitoringNote::create([
            'child_id' => $child->id,
            'user_id' => Auth::id(),
            'monitoring_date' => now()->toDateString(),
            'notes' => $request->notes,
            'intervention' => $request->intervention,
            'follow_up_status' => $request->follow_up_status ?? 'Aktif Dipantau',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Catatan pemantauan kader berhasil disimpan.',
            'note' => $note,
        ]);
    }
}
