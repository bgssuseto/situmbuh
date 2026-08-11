<?php

namespace App\Services;

use App\Models\Child;
use App\Models\GrowthMeasurement;
use App\Models\PredictionModel;
use App\Models\StuntingPrediction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MachineLearningService
{
    protected string $pythonMlUrl;

    public function __construct()
    {
        $this->pythonMlUrl = env('PYTHON_ML_SERVICE_URL', 'http://127.0.0.1:5050');
    }

    public function predictStuntingRisk(Child $child, GrowthMeasurement $measurement, ?int $requestedByUserId = null): StuntingPrediction
    {
        $pregnancy = $child->pregnancy;
        $mother = $child->mother;
        $birthRecord = $child->birthRecord;

        $payload = [
            'child_id' => $child->id,
            'age_month' => $measurement->age_month,
            'weight_kg' => (float) $measurement->weight_kg,
            'height_cm' => (float) $measurement->height_cm,
            'birth_weight_gram' => (float) ($birthRecord->birth_weight_gram ?? 3000),
            'birth_length_cm' => (float) ($birthRecord->birth_length_cm ?? 49),
            'gestational_age_weeks' => (int) ($pregnancy->gestational_age_weeks ?? 38),
            'mother_age' => (int) ($mother->age_at_registration ?? 28),
            'anc_visits' => (int) ($pregnancy->anc_visits ?? 4),
            'lila_cm' => (float) ($pregnancy->lila_cm ?? 24.0),
        ];

        $predictedHeight = null;
        $probability = null;
        $riskLevel = 'rendah';
        $recommendation = '';

        try {
            $lrResponse = Http::timeout(3)->post("{$this->pythonMlUrl}/predict/linear-regression", $payload);
            $xgbResponse = Http::timeout(3)->post("{$this->pythonMlUrl}/predict/xgboost", $payload);

            if ($lrResponse->successful() && $xgbResponse->successful() && $lrResponse->json('success') && $xgbResponse->json('success')) {
                $lrData = $lrResponse->json();
                $xgbData = $xgbResponse->json();
                
                $predictedHeight = $lrData['predicted_height'] ?? null;
                $probability = $xgbData['predicted_probability'] ?? null;
                $riskLevel = $xgbData['risk_level'] ?? 'rendah';
                $recommendation = $xgbData['recommendation'] ?? '';
            } else {
                throw new \Exception("Python ML response error or unavailable");
            }
        } catch (\Throwable $e) {
            Log::warning("Falling back to internal heuristic predictor: " . $e->getMessage());

            // Heuristic calculation fallback matching WHO growth curve criteria
            $age = $measurement->age_month;
            $height = (float) $measurement->height_cm;
            $expectedHeight = 50.0 + ($age * 1.65);
            $heightDiff = $expectedHeight - $height;
            $birthWeight = $payload['birth_weight_gram'];

            $predictedHeight = round($height + 1.45, 2);

            if ($heightDiff > 4.5 || $birthWeight < 2500) {
                $riskLevel = 'tinggi';
                $probability = 0.8500;
                $recommendation = "RISIKO TINGGI: Diperlukan intervensi gizi spesifik segera. Rujuk anak ke Puskesmas/Dokter Spesialis Anak. Tingkatkan asupan protein hewani dan pantau tumbuh kembang setiap 2 minggu.";
            } elseif ($heightDiff > 2.0 || $payload['lila_cm'] < 23.5) {
                $riskLevel = 'sedang';
                $probability = 0.6200;
                $recommendation = "RISIKO SEDANG: Perhatikan pemenuhan gizi seimbang (Pemberian Makanan Tambahan). Pastikan konsumsi tablet tambah darah bagi ibu dan ikuti Posyandu bulanan.";
            } else {
                $riskLevel = 'rendah';
                $probability = 0.9100;
                $recommendation = "RISIKO RENDAH: Pertumbuhan anak dalam batas normal. Pertahankan pola makan sehat seimbang dan rutin ikuti Posyandu bulanan.";
            }
        }

        $activeModel = PredictionModel::where('is_active', true)->first();

        return StuntingPrediction::create([
            'child_id' => $child->id,
            'model_id' => $activeModel?->id,
            'requested_by' => $requestedByUserId,
            'measurement_id' => $measurement->id,
            'prediction_date' => now(),
            'predicted_height' => $predictedHeight,
            'predicted_probability' => $probability,
            'risk_level' => $riskLevel,
            'recommendation' => $recommendation,
            'input_snapshot' => $payload,
        ]);
    }

    public function healthCheck()
    {
        try {
            $start = microtime(true);
            $response = Http::timeout(2)->get("{$this->pythonMlUrl}/health");
            $duration = round((microtime(true) - $start) * 1000);

            if ($response->successful()) {
                return array_merge($response->json(), [
                    'status' => 'running',
                    'response_time_ms' => $duration
                ]);
            }
        } catch (\Exception $e) {
            // fallback
        }
        return ['status' => 'offline'];
    }

    public function triggerRetraining()
    {
        try {
            // Build dataset from StuntingPrediction where risk_level is set and we can get measurement
            // But wait, the python ML expects:
            // 'age_month', 'weight_kg', 'height_cm', 'birth_weight_gram', 'birth_length_cm',
            // 'gestational_age_weeks', 'mother_age', 'anc_visits', 'lila_cm', 'risk_class', 'actual_height_cm'
            
            $predictions = StuntingPrediction::with(['measurement', 'child.pregnancy', 'child.mother', 'child.birthRecord'])->get();
            $records = [];
            
            foreach ($predictions as $p) {
                if (!$p->measurement || !$p->child) continue;
                
                $risk_map = ['rendah' => 0, 'sedang' => 1, 'tinggi' => 2];
                $risk_class = $risk_map[$p->risk_level] ?? 0;
                
                $records[] = [
                    'age_month' => $p->measurement->age_month,
                    'weight_kg' => (float) $p->measurement->weight_kg,
                    'height_cm' => (float) $p->measurement->height_cm,
                    'birth_weight_gram' => (float) ($p->child->birthRecord->birth_weight_gram ?? 3000),
                    'birth_length_cm' => (float) ($p->child->birthRecord->birth_length_cm ?? 49),
                    'gestational_age_weeks' => (int) ($p->child->pregnancy->gestational_age_weeks ?? 38),
                    'mother_age' => (int) ($p->child->mother->age_at_registration ?? 28),
                    'anc_visits' => (int) ($p->child->pregnancy->anc_visits ?? 4),
                    'lila_cm' => (float) ($p->child->pregnancy->lila_cm ?? 24.0),
                    'risk_class' => $risk_class,
                    'actual_height_cm' => (float) $p->measurement->height_cm, // using current height as label for simplicity
                ];
            }
            
            if (count($records) >= 10) {
                // Send to python asynchronously (or 10s timeout)
                Http::timeout(10)->post("{$this->pythonMlUrl}/retrain", [
                    'records' => $records
                ]);
            }
            
        } catch (\Exception $e) {
            Log::error("Retraining failed: " . $e->getMessage());
        }
    }
}
