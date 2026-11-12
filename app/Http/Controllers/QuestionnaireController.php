<?php

namespace App\Http\Controllers;

use App\Models\Criterion;
use App\Models\Provider;
use App\Models\Respondent;
use App\Models\ImportanceAnswer;
use App\Models\RatingAnswer;
use Illuminate\Http\Request;

class QuestionnaireController extends Controller
{
    // ==========================================
    // MODUL 3: TINGKAT KEPENTINGAN
    // ==========================================
    public function importance()
    {
        $criteria = Criterion::all();
        
        if ($criteria->isEmpty()) {
            return redirect('/')->with('error', 'Kriteria belum diatur oleh Admin.');
        }

        return view('questionnaire.importance', compact('criteria'));
    }

    public function storeImportance(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'identifier' => 'nullable|string|max:50',
            'answers' => 'required|array',
            'answers.*' => 'required|integer|min:1|max:5',
        ]);

        if (!empty($validated['identifier'])) {
            $respondent = Respondent::firstOrCreate(
                ['identifier' => $validated['identifier']],
                ['name' => $validated['name']]
            );
            if ($respondent->name !== $validated['name']) {
                 $respondent->update(['name' => $validated['name']]);
            }
        } else {
            $respondent = Respondent::create([
                'name' => $validated['name'],
                'identifier' => null,
            ]);
        }

        foreach ($validated['answers'] as $criterionId => $value) {
            ImportanceAnswer::updateOrCreate(
                [
                    'respondent_id' => $respondent->id,
                    'criterion_id' => $criterionId,
                ],
                ['value' => $value]
            );
        }

        // [PERUBAHAN UNTUK MODUL 4]
        // Simpan ID responden ke session dan redirect ke halaman penilaian provider
        session(['respondent_id' => $respondent->id]);
        return redirect()->route('questionnaire.rating')->with('success', 'Tahap 1 selesai. Silakan lanjut memberikan penilaian untuk setiap provider.');
    }

    // ==========================================
    // MODUL 4: PENILAIAN PROVIDER
    // ==========================================
    public function rating()
    {
        // Pastikan responden sudah melewati Modul 3
        $respondentId = session('respondent_id');
        if (!$respondentId) {
            return redirect()->route('questionnaire.importance')->with('error', 'Silakan isi data diri dan tingkat kepentingan terlebih dahulu.');
        }

        $providers = Provider::all();
        $criteria = Criterion::all();

        if ($providers->isEmpty() || $criteria->isEmpty()) {
            return redirect('/')->with('error', 'Data provider atau kriteria belum lengkap.');
        }

        return view('questionnaire.rating', compact('providers', 'criteria', 'respondentId'));
    }

    public function storeRating(Request $request)
    {
        $respondentId = session('respondent_id');
        if (!$respondentId) {
            return redirect()->route('questionnaire.importance')->with('error', 'Sesi Anda telah berakhir, silakan ulangi.');
        }

        // Validasi array 2 dimensi: answers[provider_id][criterion_id] = nilai (1-5)
        $validated = $request->validate([
            'answers' => 'required|array',
            'answers.*.*' => 'required|integer|min:1|max:5',
        ]);

        foreach ($validated['answers'] as $providerId => $criteriaAnswers) {
            foreach ($criteriaAnswers as $criterionId => $value) {
                RatingAnswer::updateOrCreate(
                    [
                        'respondent_id' => $respondentId,
                        'provider_id' => $providerId,
                        'criterion_id' => $criterionId,
                    ],
                    ['value' => $value]
                );
            }
        }

        // Hapus session agar tidak bisa disubmit berulang kali secara tidak sengaja
        session()->forget('respondent_id');

        return redirect()->route('questionnaire.importance')->with('success', 'Seluruh kuesioner berhasil diselesaikan. Terima kasih atas partisipasi Anda!');
    }
}