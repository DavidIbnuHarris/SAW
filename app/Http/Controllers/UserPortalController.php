<?php

namespace App\Http\Controllers;

use App\Models\Respondent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserPortalController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $latestRespondent = Respondent::where('user_id', $user->id)
            ->latest('id')
            ->first();

        return view('user.home', compact('user', 'latestRespondent'));
    }

    public function previousAnswer(Request $request): RedirectResponse
    {
        $user = $request->user();
        $latestRespondent = Respondent::where('user_id', $user->id)
            ->latest('id')
            ->first();

        if (!$latestRespondent) {
            return redirect()
                ->route('user.home')
                ->with('info', 'Anda belum pernah mengisi kuesioner melalui akun ini. Silakan klik tombol Isi Kuesioner.');
        }

        return redirect()->route('questionnaire.result', $latestRespondent->id);
    }
}