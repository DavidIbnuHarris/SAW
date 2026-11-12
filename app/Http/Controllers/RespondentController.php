<?php

namespace App\Http\Controllers;

use App\Models\Respondent;
use Illuminate\Http\Request;

class RespondentController extends Controller
{
    public function index()
    {
        // Mengurutkan dari yang terbaru
        $respondents = Respondent::latest()->get(); 
        return view('respondents.index', compact('respondents'));
    }

    public function create()
    {
        return view('respondents.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'identifier' => 'nullable|string|max:50',
        ]);

        Respondent::create($validated);
        return redirect()->route('respondents.index')->with('success', 'Data responden berhasil ditambahkan.');
    }

    public function edit(Respondent $respondent)
    {
        return view('respondents.edit', compact('respondent'));
    }

    public function update(Request $request, Respondent $respondent)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'identifier' => 'nullable|string|max:50',
        ]);

        $respondent->update($validated);
        return redirect()->route('respondents.index')->with('success', 'Data responden berhasil diperbarui.');
    }

    public function destroy(Respondent $respondent)
    {
        $respondent->delete();
        return redirect()->route('respondents.index')->with('success', 'Data responden berhasil dihapus.');
    }
}