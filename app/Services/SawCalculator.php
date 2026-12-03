<?php

namespace App\Services;

use App\Models\Criterion;
use App\Models\Provider;
use App\Models\ImportanceAnswer;
use App\Models\RatingAnswer;
use App\Models\Respondent;

class SawCalculator
{
    public function calculate()
    {
        $criteria = Criterion::all();
        $providers = Provider::all();
        $totalRespondents = Respondent::count();

        // Tangani kasus tepi: Hindari error division by zero jika database kosong
        if ($totalRespondents === 0 || $criteria->isEmpty() || $providers->isEmpty()) {
            return null;
        }

        // TAHAP 3: Bobot Kepentingan (W) berdasarkan Kuesioner A
        $wAverages = [];
        $wTotal = 0;
        foreach ($criteria as $criterion) {
            $avg = ImportanceAnswer::where('criterion_id', $criterion->id)->avg('score') ?? 0;
            $wAverages[$criterion->id] = $avg;
            $wTotal += $avg;
        }

        $w = [];
        foreach ($criteria as $criterion) {
            $w[$criterion->id] = $wTotal > 0 ? ($wAverages[$criterion->id] / $wTotal) : 0;
        }

        // TAHAP 4: Matriks Keputusan (X) berdasarkan Kuesioner B
        $x = [];
        foreach ($providers as $provider) {
            foreach ($criteria as $criterion) {
                $avgScore = RatingAnswer::where('provider_id', $provider->id)
                    ->where('criterion_id', $criterion->id)
                    ->avg('score') ?? 0;
                $x[$provider->id][$criterion->id] = $avgScore;
            }
        }

        // TAHAP 5: Normalisasi Matriks (R) - Semua Kriteria adalah BENEFIT
        $r = [];
        $maxC = [];
        foreach ($criteria as $criterion) {
            $colValues = array_column(array_values($x), $criterion->id);
            $maxC[$criterion->id] = !empty($colValues) ? max($colValues) : 0;
        }

        foreach ($providers as $provider) {
            foreach ($criteria as $criterion) {
                $maxVal = $maxC[$criterion->id];
                $r[$provider->id][$criterion->id] = $maxVal > 0 ? ($x[$provider->id][$criterion->id] / $maxVal) : 0;
            }
        }

        // TAHAP 6: Nilai Preferensi (V)
        $v = [];
        foreach ($providers as $provider) {
            $vScore = 0;
            foreach ($criteria as $criterion) {
                $vScore += $r[$provider->id][$criterion->id] * $w[$criterion->id];
            }
            $v[$provider->id] = $vScore;
        }

        // TAHAP 7: Perangkingan
        arsort($v); // Mengurutkan dari terbesar ke terkecil

        $ranking = [];
        $rank = 1;
        foreach ($v as $providerId => $score) {
            $ranking[] = [
                'rank' => $rank++,
                'provider' => $providers->firstWhere('id', $providerId),
                'score' => $score
            ];
        }

        return [
            'total_respondents' => $totalRespondents,
            'criteria' => $criteria,
            'providers' => $providers,
            'w_averages' => $wAverages,
            'w_total' => $wTotal,
            'w' => $w,
            'x' => $x,
            'max_c' => $maxC,
            'r' => $r,
            'v' => $v,
            'ranking' => $ranking,
            'recommended' => $ranking[0] ?? null
        ];
    }
}