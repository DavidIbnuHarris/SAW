<?php

namespace App\Console\Commands;

use App\Models\Criterion;
use App\Models\ImportanceAnswer;
use App\Models\Provider;
use App\Models\RatingAnswer;
use App\Models\Respondent;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class SyncGoogleForm extends Command
{
    protected $signature = 'spk:sync-form';
    protected $description = 'Sinkronisasi jawaban Google Form dari CSV publik tanpa menghapus data form web';

    public function handle()
    {
        $csvUrl = 'https://docs.google.com/spreadsheets/d/e/2PACX-1vQRIHa-_pR3IzLpqr6mdhjbnuUZah0nrCMzUMkCJe_BHAPsfLmdA7kyLHWzLAJznouD-A-AEf6PmHof/pub?output=csv';

        $this->info('Mengunduh data CSV dari Google Sheets...');
        $response = Http::withoutVerifying()->get($csvUrl);

        if (!$response->ok()) {
            $this->error('Gagal mengunduh CSV. Pastikan link benar dan dapat diakses publik.');
            return;
        }

        $rawLines = preg_split("/\r\n|\n|\r/", trim($response->body()));
        if (empty($rawLines) || count($rawLines) <= 1) {
            $this->warn('Data CSV kosong atau tidak ada baris jawaban.');
            return;
        }

        $rows = array_map('str_getcsv', $rawLines);
        array_shift($rows); // Buang baris header

        $criteria = Criterion::orderBy('id')->get();
        $providers = Provider::orderBy('id')->get();

        if ($criteria->isEmpty() || $providers->isEmpty()) {
            $this->error('Tabel criteria atau providers kosong! Isi data master terlebih dahulu.');
            return;
        }

        DB::beginTransaction();
        try {
            // Hapus hanya responden yang berasal dari google_form agar data form web (source = 'web') tetap aman
            $oldFormIds = Respondent::where('source', 'google_form')->pluck('id');
            if ($oldFormIds->isNotEmpty()) {
                RatingAnswer::whereIn('respondent_id', $oldFormIds)->delete();
                ImportanceAnswer::whereIn('respondent_id', $oldFormIds)->delete();
                Respondent::whereIn('id', $oldFormIds)->delete();
            }

            $importanceStartIndex = 4;
            $ratingStartIndex = 9;
            $count = 0;

            foreach ($rows as $index => $row) {
                if (!isset($row[0]) || trim((string) $row[0]) === '') {
                    continue;
                }

                $nameCandidate = isset($row[2]) ? trim((string) $row[2]) : '';
                $respondentName = $nameCandidate !== '' ? $nameCandidate : 'Responden Form ' . ($index + 1);

                $respondent = Respondent::create([
                    'name' => $respondentName,
                    'source' => 'google_form',
                ]);

                foreach ($criteria as $i => $criterion) {
                    $rawVal = $row[$importanceStartIndex + $i] ?? 0;
                    $score = $this->parseLikertScore($rawVal);

                    ImportanceAnswer::create([
                        'respondent_id' => $respondent->id,
                        'criterion_id' => $criterion->id,
                        'value' => $score,
                    ]);
                }

                $colOffset = 0;
                foreach ($providers as $provider) {
                    foreach ($criteria as $criterion) {
                        $rawVal = $row[$ratingStartIndex + $colOffset] ?? 0;
                        $score = $this->parseLikertScore($rawVal);

                        RatingAnswer::create([
                            'respondent_id' => $respondent->id,
                            'provider_id' => $provider->id,
                            'criterion_id' => $criterion->id,
                            'value' => $score,
                        ]);
                        $colOffset++;
                    }
                }

                $count++;
            }

            DB::commit();
            $this->info("Sinkronisasi Google Form sukses! Total data tersimpan: {$count} responden.");
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('Terjadi kesalahan saat memproses data: ' . $e->getMessage());
        }
    }

    private function parseLikertScore($raw): int
    {
        if (is_numeric($raw)) {
            $num = (int) round((float) $raw);
            return max(0, min(5, $num));
        }

        $text = strtolower(trim((string) $raw));
        if ($text === '') {
            return 0;
        }

        if (preg_match('/^([0-5])\b/', $text, $matches)) {
            return (int) $matches[1];
        }

        $map = [
            'sangat tidak setuju' => 1,
            'sangat tidak penting' => 1,
            'tidak setuju' => 2,
            'tidak penting' => 2,
            'cukup' => 3,
            'netral' => 3,
            'setuju' => 4,
            'penting' => 4,
            'sangat setuju' => 5,
            'sangat penting' => 5,
        ];

        return $map[$text] ?? 0;
    }
}