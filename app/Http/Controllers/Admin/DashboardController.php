<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Models\Mother;
use App\Models\PredictionModel;
use App\Models\Puskesmas;
use App\Models\StuntingPrediction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Services\MachineLearningService;

class DashboardController extends Controller
{
    public function index()
    {
        $totalChildren = Child::count();
        $totalMothers  = Mother::count();
        $totalKader    = User::whereHas('role', fn($q) => $q->where('name', 'kader'))->count();
        $totalPuskesmas = Puskesmas::count();

        $bblrCount    = Child::where('bblr_status', true)->count();
        $nonBblrCount = Child::where('bblr_status', false)->count();

        // Latest stunting risk levels
        $latestPredictions = DB::table('stunting_predictions as sp1')
            ->join(DB::raw('(SELECT child_id, MAX(prediction_date) as max_date FROM stunting_predictions GROUP BY child_id) as sp2'), function($join) {
                $join->on('sp1.child_id', '=', 'sp2.child_id')
                     ->on('sp1.prediction_date', '=', 'sp2.max_date');
            })
            ->select('sp1.risk_level', DB::raw('count(*) as count'))
            ->groupBy('sp1.risk_level')
            ->pluck('count', 'risk_level')
            ->toArray();

        $riskSummary = [
            'rendah' => $latestPredictions['rendah'] ?? 0,
            'sedang' => $latestPredictions['sedang'] ?? 0,
            'tinggi' => $latestPredictions['tinggi'] ?? 0,
        ];

        return response()->json([
            'success' => true,
            'kpis' => [
                'total_children' => $totalChildren,
                'total_mothers' => $totalMothers,
                'total_kader' => $totalKader,
                'total_puskesmas' => $totalPuskesmas,
                'bblr_count' => $bblrCount,
                'non_bblr_count' => $nonBblrCount,
            ],
            'risk_summary' => $riskSummary,
        ]);
    }

    public function mapData()
    {
        $puskesmasList = Puskesmas::all()->map(function ($pkm) {
            $childrenQuery = Child::whereHas('mother', fn($q) => $q->where('puskesmas_id', $pkm->id));
            $totalChildren = (clone $childrenQuery)->count();
            $bblrCount = (clone $childrenQuery)->where('bblr_status', true)->count();

            // High & medium risk in this puskesmas
            $childIds = $childrenQuery->pluck('id');

            $highRiskCount = DB::table('stunting_predictions as sp1')
                ->whereIn('sp1.child_id', $childIds)
                ->where('sp1.risk_level', 'tinggi')
                ->count();

            $mediumRiskCount = DB::table('stunting_predictions as sp1')
                ->whereIn('sp1.child_id', $childIds)
                ->where('sp1.risk_level', 'sedang')
                ->count();

            return [
                'id' => $pkm->id,
                'code' => $pkm->code,
                'name' => $pkm->name,
                'village' => $pkm->village,
                'district' => $pkm->district,
                'latitude' => (float) $pkm->latitude,
                'longitude' => (float) $pkm->longitude,
                'total_children' => $totalChildren,
                'bblr_count' => $bblrCount,
                'high_risk_count' => $highRiskCount,
                'medium_risk_count' => $mediumRiskCount,
            ];
        });

        return response()->json([
            'success' => true,
            'puskesmas' => $puskesmasList,
        ]);
    }

    public function predictionModels()
    {
        $models = PredictionModel::withCount('predictions')->get();

        return response()->json([
            'success' => true,
            'models' => $models,
        ]);
    }

    public function mlStatus(MachineLearningService $mlService)
    {
        $status = $mlService->healthCheck();
        
        $logs = StuntingPrediction::with(['child.mother.puskesmas'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'date' => $p->created_at,
                    'child' => $p->child->name,
                    'puskesmas' => $p->child->mother->puskesmas->name ?? '-',
                    'risk_level' => $p->risk_level,
                    'predicted_height' => $p->predicted_height_cm,
                ];
            });

        return response()->json([
            'success' => true,
            'ml_service' => $status,
            'recent_logs' => $logs
        ]);
    }

    public function startPythonService()
    {
        try {
            $basePath = base_path();
            // Popen runs in background on Windows using 'start /B'
            $command = "start /B python \"$basePath\\ml_service\\app.py\"";
            pclose(popen($command, "r"));
            
            return response()->json([
                'success' => true,
                'message' => 'Python service start command sent'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to start Python service: ' . $e->getMessage()
            ], 500);
        }
    }

    public function stopPythonService()
    {
        try {
            // Windows specific command to kill process on port 5000
            $command = 'FOR /F "tokens=5" %a in (\'netstat -aon ^| find ":5000" ^| find "LISTENING"\') do taskkill /f /pid %a';
            exec($command);
            
            return response()->json([
                'success' => true,
                'message' => 'Python service stop command sent'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to stop Python service: ' . $e->getMessage()
            ], 500);
        }
    }
}
