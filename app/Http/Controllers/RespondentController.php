<?php

namespace App\Http\Controllers;

use App\Models\Respondent;
use Illuminate\Support\Facades\Artisan;

class RespondentController extends Controller
{
    public function index()
    {
        $respondents = Respondent::orderBy('id', 'desc')->paginate(15);

        return view('respondents.index', compact('respondents'));
    }

    public function sync()
    {
        try {
            Artisan::call('spk:sync-form');
            $output = trim(Artisan::output());

            return redirect()
                ->route('respondents.index')
                ->with('success', $output !== '' ? $output : 'Sinkronisasi Google Form selesai.');
        } catch (\Exception $e) {
            return redirect()
                ->route('respondents.index')
                ->with('error', 'Gagal melakukan sinkronisasi: ' . $e->getMessage());
        }
    }

    public function destroy(Respondent $respondent)
    {
        $respondent->delete();

        return redirect()
            ->route('respondents.index')
            ->with('success', 'Data responden berhasil dihapus.');
    }
}