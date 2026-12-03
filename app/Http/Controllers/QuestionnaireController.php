<?php

namespace App\Http\Controllers;

use App\Models\Criterion;
use App\Models\ImportanceAnswer;
use App\Models\Provider;
use App\Models\RatingAnswer;
use App\Models\Respondent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class QuestionnaireController extends Controller
{
    public function index()
    {
        $criteria = Criterion::orderBy('id')->get();
        $providers = Provider::orderBy('id')->get();

        if ($criteria->isEmpty() || $providers->isEmpty()) {
            return response('Admin belum mengatur Data Alternatif atau Kriteria.', 403);
        }

        return view('questionnaire.index', compact('criteria', 'providers'));
    }

    public function store(Request $request)
    {
        $criteria = Criterion::orderBy('id')->get();
        $providers = Provider::orderBy('id')->get();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'identifier' => 'nullable|string|max:50',
            'program_study' => 'nullable|string|max:120',
            'semester' => 'nullable|string|max:30',
            'current_provider' => 'nullable|string|max:80',
            'importance' => 'required|array',
            'importance.*' => 'required|integer|min:1|max:5',
            'rating' => 'required|array',
            'rating.*.*' => 'required|integer|min:0|max:5',
        ]);

        DB::beginTransaction();
        try {
            $respondent = Respondent::create([
                'user_id' => $request->user()?->id,
                'name' => $validated['name'],
                'identifier' => $validated['identifier'] ?? null,
                'program_study' => $validated['program_study'] ?? null,
                'semester' => $validated['semester'] ?? null,
                'current_provider' => $validated['current_provider'] ?? null,
                'source' => 'web',
            ]);

            foreach ($criteria as $criterion) {
                $score = (int) ($validated['importance'][$criterion->id] ?? 0);
                ImportanceAnswer::create([
                    'respondent_id' => $respondent->id,
                    'criterion_id' => $criterion->id,
                    'value' => $score,
                ]);
            }

            foreach ($providers as $provider) {
                foreach ($criteria as $criterion) {
                    $score = (int) ($validated['rating'][$provider->id][$criterion->id] ?? 0);
                    RatingAnswer::create([
                        'respondent_id' => $respondent->id,
                        'provider_id' => $provider->id,
                        'criterion_id' => $criterion->id,
                        'value' => $score,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('questionnaire.result', $respondent->id);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan jawaban: ' . $e->getMessage());
        }
    }

    public function result(Respondent $respondent)
    {
        $apiUrl = env('SAW_API_URL', 'http://127.0.0.1:8001') . '/api/saw/calculate/respondent/' . $respondent->id;
        $results = null;
        $apiError = null;

        try {
            $response = Http::timeout(10)->get($apiUrl);
            if ($response->successful()) {
                $data = $response->json();
                if (!empty($data['has_data'])) {
                    $results = $data;
                } else {
                    $apiError = $data['message'] ?? 'Hasil perhitungan belum tersedia.';
                }
            } else {
                $apiError = 'Layanan FastAPI mengembalikan status HTTP ' . $response->status();
            }
        } catch (\Exception $e) {
            $apiError = 'Tidak dapat terhubung ke layanan FastAPI (pastikan Uvicorn berjalan di port 8001). Detail: ' . $e->getMessage();
        }

        return view('questionnaire.result', compact('respondent', 'results', 'apiError'));
    }
}