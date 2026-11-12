<?php

namespace App\Services;

use App\Models\Criterion;
use App\Models\Provider;
use App\Models\ImportanceAnswer;
use App\Models\RatingAnswer;
use App\Models\CalculationResult;
use Illuminate\Support\Facades\DB;

class SawCalculator
{
    /**
     * Menjalankan seluruh proses perhitungan SAW
     * Mengembalikan array berisi Matriks X, R, V, beserta hasilnya
     */
    public function calculate()
    {
        // Langkah 3: Hitung dan Update Bobot Kriteria dari kuesioner kepentingan
        $this->updateCriteriaWeights();

        $providers = Provider::all();
        $criteria = Criterion::all(); // Mengambil kriteria dengan bobot yang sudah di-update

        $matrixX = [];
        $matrixR = [];
        $matrixV = [];

        // Optimasi Query: Ambil rata-rata rating (matriks X) secara massal tanpa looping query
        $avgRatings = RatingAnswer::select('provider_id', 'criterion_id', DB::raw('AVG(value) as avg_value'))
            ->groupBy('provider_id', 'criterion_id')
            ->get()
            ->keyBy(function ($item) {
                return $item->provider_id . '_' . $item->criterion_id;
            });

        $minMaxX = []; // Menyimpan nilai min dan max per kriteria untuk normalisasi
        foreach ($criteria as $criterion) {
            $minMaxX[$criterion->id] = ['min' => null, 'max' => null];
        }

        // Langkah 4: Bangun Matriks Keputusan (X) dan cari nilai Min/Max
        foreach ($providers as $provider) {
            foreach ($criteria as $criterion) {
                $key = $provider->id . '_' . $criterion->id;
                // Jika belum ada yang menilai, default 0
                $val = isset($avgRatings[$key]) ? (float) $avgRatings[$key]->avg_value : 0;
                $matrixX[$provider->id][$criterion->id] = $val;

                // Update min/max untuk kriteria ini
                if ($minMaxX[$criterion->id]['min'] === null || $val < $minMaxX[$criterion->id]['min']) {
                    $minMaxX[$criterion->id]['min'] = $val;
                }
                if ($minMaxX[$criterion->id]['max'] === null || $val > $minMaxX[$criterion->id]['max']) {
                    $minMaxX[$criterion->id]['max'] = $val;
                }
            }
        }

        // Langkah 5: Normalisasi Matriks (R)
        foreach ($providers as $provider) {
            foreach ($criteria as $criterion) {
                $xVal = $matrixX[$provider->id][$criterion->id];
                $max = $minMaxX[$criterion->id]['max'];
                $min = $minMaxX[$criterion->id]['min'];
                $type = $criterion->type; // 'benefit' atau 'cost'

                $rVal = 0;
                if ($type === 'benefit') {
                    $rVal = ($max != 0) ? $xVal / $max : 0;
                } else { // type cost
                    $rVal = ($xVal != 0) ? $min / $xVal : 0;
                }
                $matrixR[$provider->id][$criterion->id] = $rVal;
            }
        }

        // Langkah 6: Hitung Nilai Preferensi (V)
        $rankingData = [];
        foreach ($providers as $provider) {
            $vVal = 0;
            foreach ($criteria as $criterion) {
                $wVal = $criterion->weight;
                $rVal = $matrixR[$provider->id][$criterion->id];
                // V_i = jumlah (w_j * r_ij)
                $vVal += ($wVal * $rVal);
            }
            $matrixV[$provider->id] = $vVal;

            $rankingData[] = [
                'provider_id' => $provider->id,
                'score' => $vVal,
            ];
        }

        // Langkah 7: Perangkingan
        // Urutkan nilai V dari terbesar ke terkecil
        usort($rankingData, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        // Simpan hasil ke database tabel calculation_results
        DB::beginTransaction();
        try {
            // Kosongkan tabel hasil yang lama
            CalculationResult::truncate();
            
            // Simpan yang baru
            foreach ($rankingData as $index => $rankItem) {
                CalculationResult::create([
                    'provider_id' => $rankItem['provider_id'],
                    'score' => $rankItem['score'],
                    'rank' => $index + 1 // Rank 1, 2, 3, dst
                ]);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        // Ambil data hasil akhir lengkap dengan nama provider
        $results = CalculationResult::with('provider')->orderBy('rank')->get();

        // Kembalikan semua matriks agar bisa ditampilkan ke Admin
        return [
            'providers' => $providers,
            'criteria'  => $criteria,
            'matrixX'   => $matrixX,
            'matrixR'   => $matrixR,
            'matrixV'   => $matrixV,
            'results'   => $results,
        ];
    }

    /**
     * Menghitung ulang bobot kriteria (w_j) berdasarkan kuesioner kepentingan
     * Menyimpan hasil ke tabel criteria
     */
    public function updateCriteriaWeights()
    {
        // Ambil rata-rata tingkat kepentingan per kriteria
        $avgImportance = ImportanceAnswer::select('criterion_id', DB::raw('AVG(value) as avg_value'))
            ->groupBy('criterion_id')
            ->get()
            ->keyBy('criterion_id');

        $sumAverages = $avgImportance->sum('avg_value');

        // Pastikan ada data kuesioner sebelum menimpa bobot
        if ($sumAverages > 0) {
            $criteria = Criterion::all();
            
            DB::beginTransaction();
            try {
                foreach ($criteria as $criterion) {
                    $avg = isset($avgImportance[$criterion->id]) ? (float) $avgImportance[$criterion->id]->avg_value : 0;
                    // Normalisasi supaya total bobot = 1
                    $normalizedWeight = $avg / $sumAverages;
                    
                    // Update kolom weight di database
                    $criterion->update(['weight' => $normalizedWeight]);
                }
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        }
    }
}