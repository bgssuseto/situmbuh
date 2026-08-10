<?php

namespace Database\Seeders;

use App\Models\BirthRecord;
use App\Models\Child;
use App\Models\ChildMonitoringNote;
use App\Models\GrowthMeasurement;
use App\Models\Mother;
use App\Models\MotherEducation;
use App\Models\Occupation;
use App\Models\PredictionModel;
use App\Models\Pregnancy;
use App\Models\Puskesmas;
use App\Models\Role;
use App\Models\StuntingPrediction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $adminRole = Role::create(['name' => 'admin', 'description' => 'Administrator Sistem']);
        $kaderRole = Role::create(['name' => 'kader', 'description' => 'Kader Posyandu/Puskesmas']);
        $ibuRole   = Role::create(['name' => 'ibu',   'description' => 'Ibu/Orang Tua Anak']);

        // 2. Puskesmas
        $puskesmasList = [
            [
                'code' => 'PKM-001',
                'name' => 'Puskesmas Sidorekso',
                'address' => 'Jl. Raya Sidorekso No. 12',
                'village' => 'Sidorekso',
                'district' => 'Kaliwungu',
                'regency' => 'Kudus',
                'latitude' => -6.8042,
                'longitude' => 110.8423,
            ],
            [
                'code' => 'PKM-002',
                'name' => 'Puskesmas Kaliwungu',
                'address' => 'Jl. Kudus - Jepara KM 5',
                'village' => 'Kaliwungu',
                'district' => 'Kaliwungu',
                'regency' => 'Kudus',
                'latitude' => -6.8125,
                'longitude' => 110.8250,
            ],
            [
                'code' => 'PKM-003',
                'name' => 'Puskesmas Ngemplak',
                'address' => 'Jl. Ngemplak Raya No. 45',
                'village' => 'Ngemplak',
                'district' => 'Undaan',
                'regency' => 'Kudus',
                'latitude' => -6.7912,
                'longitude' => 110.8560,
            ],
            [
                'code' => 'PKM-004',
                'name' => 'Puskesmas Undaan',
                'address' => 'Jl. Undaan Lor No. 88',
                'village' => 'Undaan Lor',
                'district' => 'Undaan',
                'regency' => 'Kudus',
                'latitude' => -6.8450,
                'longitude' => 110.8120,
            ],
        ];

        $createdPuskesmas = [];
        foreach ($puskesmasList as $pkm) {
            $createdPuskesmas[$pkm['code']] = Puskesmas::create($pkm);
        }

        // 3. Educations & Occupations
        $educations = ['SD', 'SMP', 'SMA', 'SMK', 'D3', 'S1', 'S2', 'Tidak Sekolah'];
        $eduMap = [];
        foreach ($educations as $edu) {
            $eduMap[$edu] = MotherEducation::create(['name' => $edu]);
        }

        $occupations = ['IRT', 'Karyawan', 'Swasta', 'Buruh', 'Djarum', 'Karyawan Swasta'];
        $occMap = [];
        foreach ($occupations as $occ) {
            $occMap[$occ] = Occupation::create(['name' => $occ]);
        }

        // 4. Users
        $adminUser = User::create([
            'role_id' => $adminRole->id,
            'puskesmas_id' => null,
            'name' => 'Dr. Administrator Utama',
            'email' => 'admin@situmbuh.go.id',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
            'is_active' => true,
        ]);

        $kaderUsers = [];
        foreach ($createdPuskesmas as $code => $pkmObj) {
            $kaderUsers[$code] = User::create([
                'role_id' => $kaderRole->id,
                'puskesmas_id' => $pkmObj->id,
                'name' => "Kader {$pkmObj->name}",
                'email' => "kader." . strtolower(str_replace(' ', '', $pkmObj->village)) . "@situmbuh.go.id",
                'password' => Hash::make('password'),
                'phone' => '08571234' . rand(1000, 9999),
                'is_active' => true,
            ]);
        }

        $ibuUser = User::create([
            'role_id' => $ibuRole->id,
            'puskesmas_id' => $createdPuskesmas['PKM-001']->id,
            'name' => 'Siti Aminah',
            'email' => 'ibu.anisa@situmbuh.go.id',
            'password' => Hash::make('password'),
            'phone' => '081987654321',
            'is_active' => true,
        ]);

        // 5. Prediction Model Metadata
        $activeModel = PredictionModel::create([
            'name' => 'XGBoost & Linear Regression Stunting Predictor',
            'algorithm' => 'XGBoost + Linear Regression',
            'version' => '1.0.0',
            'target' => 'stunting_risk_and_predicted_height',
            'features' => [
                'age_month', 'weight_kg', 'height_cm', 'birth_weight_gram',
                'birth_length_cm', 'gestational_age_weeks', 'mother_age', 'anc_visits', 'lila_cm'
            ],
            'accuracy' => 0.9450,
            'precision_score' => 0.9230,
            'recall_score' => 0.9120,
            'f1_score' => 0.9170,
            'is_active' => true,
        ]);

        // 6. Sample Mothers, Pregnancies, Children, Birth Records & Time-series Measurements
        $sampleData = [
            [
                'pkm' => 'PKM-001',
                'mother_name' => 'Siti Aminah',
                'nik_mother' => '3319014508920001',
                'user_id' => $ibuUser->id,
                'edu' => 'SMA',
                'occ' => 'IRT',
                'child_name' => 'Anisa Rahmawati',
                'gender' => 'P',
                'birth_weight' => 2170, // BBLR (< 2500g)
                'birth_length' => 45.0,
                'lila' => 22.5,
                'anc' => 4,
                'risk_tendency' => 'sedang',
            ],
            [
                'pkm' => 'PKM-001',
                'mother_name' => 'Rina Wijaya',
                'nik_mother' => '3319015203950002',
                'edu' => 'D3',
                'occ' => 'Karyawan',
                'child_name' => 'Bintang Saputra',
                'gender' => 'L',
                'birth_weight' => 3100, // Non BBLR
                'birth_length' => 50.0,
                'lila' => 24.5,
                'anc' => 8,
                'risk_tendency' => 'rendah',
            ],
            [
                'pkm' => 'PKM-002',
                'mother_name' => 'Dewi Lestari',
                'nik_mother' => '3319026104900003',
                'edu' => 'SMP',
                'occ' => 'Buruh',
                'child_name' => 'Cahaya Putri',
                'gender' => 'P',
                'birth_weight' => 1940, // BBLR
                'birth_length' => 43.5,
                'lila' => 21.0,
                'anc' => 3,
                'risk_tendency' => 'tinggi',
            ],
            [
                'pkm' => 'PKM-002',
                'mother_name' => 'Eka Pertiwi',
                'nik_mother' => '3319024809930004',
                'edu' => 'S1',
                'occ' => 'Karyawan Swasta',
                'child_name' => 'Daffa Pratama',
                'gender' => 'L',
                'birth_weight' => 3250, // Non BBLR
                'birth_length' => 51.0,
                'lila' => 25.0,
                'anc' => 9,
                'risk_tendency' => 'rendah',
            ],
            [
                'pkm' => 'PKM-003',
                'mother_name' => 'Farida Hanum',
                'nik_mother' => '3319035501910005',
                'edu' => 'SMA',
                'occ' => 'Djarum',
                'child_name' => 'Elang Kusuma',
                'gender' => 'L',
                'birth_weight' => 2360, // BBLR
                'birth_length' => 46.0,
                'lila' => 22.0,
                'anc' => 5,
                'risk_tendency' => 'sedang',
            ],
            [
                'pkm' => 'PKM-003',
                'mother_name' => 'Gita Gutawa',
                'nik_mother' => '3319034211940006',
                'edu' => 'SMK',
                'occ' => 'Swasta',
                'child_name' => 'Fitri Handayani',
                'gender' => 'P',
                'birth_weight' => 2950, // Non BBLR
                'birth_length' => 48.5,
                'lila' => 24.0,
                'anc' => 7,
                'risk_tendency' => 'rendah',
            ],
            [
                'pkm' => 'PKM-004',
                'mother_name' => 'Heny Sulastri',
                'nik_mother' => '3319046712890007',
                'edu' => 'SD',
                'occ' => 'Buruh',
                'child_name' => 'Gilang Ramadhan',
                'gender' => 'L',
                'birth_weight' => 1880, // BBLR
                'birth_length' => 42.0,
                'lila' => 20.5,
                'anc' => 2,
                'risk_tendency' => 'tinggi',
            ],
            [
                'pkm' => 'PKM-004',
                'mother_name' => 'Indah Permata',
                'nik_mother' => '3319044907960008',
                'edu' => 'S1',
                'occ' => 'Karyawan Swasta',
                'child_name' => 'Hafizah Naura',
                'gender' => 'P',
                'birth_weight' => 3400, // Non BBLR
                'birth_length' => 52.0,
                'lila' => 26.0,
                'anc' => 10,
                'risk_tendency' => 'rendah',
            ],
        ];

        foreach ($sampleData as $idx => $item) {
            $pkmObj = $createdPuskesmas[$item['pkm']];
            $kaderUser = $kaderUsers[$item['pkm']];

            // Create Mother
            $mother = Mother::create([
                'user_id' => $item['user_id'] ?? null,
                'puskesmas_id' => $pkmObj->id,
                'nik' => $item['nik_mother'],
                'name' => $item['mother_name'],
                'birth_date' => now()->subYears(rand(22, 35))->toDateString(),
                'age_at_registration' => rand(22, 35),
                'education_id' => $eduMap[$item['edu']]->id,
                'occupation_id' => $occMap[$item['occ']]->id,
            ]);

            // Create Pregnancy
            $pregnancy = Pregnancy::create([
                'mother_id' => $mother->id,
                'pregnancy_number' => 1,
                'pregnancy_spacing_months' => 24,
                'hb_first_trimester' => 11.5,
                'hb_third_trimester' => 11.2,
                'lila_cm' => $item['lila'],
                'anc_visits' => $item['anc'],
                'iron_tablet_consumption' => true,
                'hypertension_status' => $item['risk_tendency'] === 'tinggi' ? 'Pre-eklampsia Ringan' : 'Normal',
                'tfu_cm' => 28.0,
                'gestational_age_weeks' => $item['birth_weight'] < 2500 ? 36 : 39,
                'multiple_pregnancy' => false,
                'infection_history' => 'Tidak ada',
            ]);

            $isBblr = $item['birth_weight'] < 2500;
            $birthDate = now()->subMonths(18)->startOfMonth();

            // Create Child
            $child = Child::create([
                'mother_id' => $mother->id,
                'pregnancy_id' => $pregnancy->id,
                'nik' => '3319' . sprintf('%02d', $idx + 1) . '200124000' . ($idx + 1),
                'name' => $item['child_name'],
                'gender' => $item['gender'],
                'birth_date' => $birthDate->toDateString(),
                'birth_place' => 'Puskesmas ' . $pkmObj->village,
                'bblr_status' => $isBblr,
            ]);

            // Create Birth Record
            $birthRecord = BirthRecord::create([
                'child_id' => $child->id,
                'birth_weight_gram' => $item['birth_weight'],
                'birth_length_cm' => $item['birth_length'],
                'birth_head_circumference_cm' => 33.5,
                'gestational_age_weeks' => $pregnancy->gestational_age_weeks,
                'birth_date' => $birthDate->toDateString(),
            ]);

            // Generate 18 Months Time-series Growth Measurements & Predictions
            $currWeight = $item['birth_weight'] / 1000.0;
            $currHeight = $item['birth_length'];

            for ($month = 1; $month <= 18; $month++) {
                // Growth rate
                $weightInc = $isBblr ? rand(30, 45) / 100.0 : rand(45, 60) / 100.0;
                $heightInc = $item['risk_tendency'] === 'tinggi' ? rand(8, 12) / 10.0 : rand(13, 17) / 10.0;

                $currWeight += $weightInc;
                $currHeight += $heightInc;

                $measurementDate = (clone $birthDate)->addMonths($month)->toDateString();

                $measurement = GrowthMeasurement::create([
                    'child_id' => $child->id,
                    'recorded_by' => $kaderUser->id,
                    'measurement_date' => $measurementDate,
                    'age_month' => $month,
                    'weight_kg' => round($currWeight, 2),
                    'height_cm' => round($currHeight, 2),
                    'head_circumference_cm' => round(34.0 + ($month * 0.4), 2),
                    'bmi' => round($currWeight / (($currHeight / 100) ** 2), 2),
                    'measurement_source' => 'Posyandu ' . $pkmObj->village,
                    'notes' => "Pengukuran rutin bulan ke-{$month}",
                ]);

                // Generate Prediction record for month 6, 12, 18
                if (in_array($month, [6, 12, 18])) {
                    $predictedHeight = round($currHeight + 1.45, 2);
                    $prob = $item['risk_tendency'] === 'tinggi' ? 0.8450 : ($item['risk_tendency'] === 'sedang' ? 0.6250 : 0.9120);

                    StuntingPrediction::create([
                        'child_id' => $child->id,
                        'model_id' => $activeModel->id,
                        'requested_by' => $kaderUser->id,
                        'measurement_id' => $measurement->id,
                        'prediction_date' => $measurementDate . ' 10:00:00',
                        'predicted_height' => $predictedHeight,
                        'predicted_probability' => $prob,
                        'risk_level' => $item['risk_tendency'],
                        'recommendation' => $item['risk_tendency'] === 'tinggi'
                            ? 'Intervensi khusus gizi spesifik & rujukan faskes.'
                            : ($item['risk_tendency'] === 'sedang' ? 'Tingkatkan PMT & edukasi gizi seimbang.' : 'Pertahankan konsumsi gizi seimbang.'),
                        'input_snapshot' => [
                            'age_month' => $month,
                            'weight_kg' => round($currWeight, 2),
                            'height_cm' => round($currHeight, 2),
                            'birth_weight_gram' => $item['birth_weight'],
                            'birth_length_cm' => $item['birth_length'],
                            'lila_cm' => $item['lila'],
                        ],
                    ]);
                }
            }

            // Create Monitoring Note
            ChildMonitoringNote::create([
                'child_id' => $child->id,
                'user_id' => $kaderUser->id,
                'monitoring_date' => now()->toDateString(),
                'notes' => "Anak diukur dalam kondisi sehat di Posyandu {$pkmObj->village}.",
                'intervention' => $isBblr ? 'Pemberian Makanan Tambahan (PMT) biskuit & susu balita.' : 'Konseling gizi seimbang.',
                'follow_up_status' => 'Aktif Dipantau',
            ]);
        }
    }
}
