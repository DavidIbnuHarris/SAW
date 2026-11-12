<?php

namespace App\Http\Controllers;

use App\Models\Criterion;
use Illuminate\Http\Request;

class CriterionController extends Controller
{
    public function index()
    {
        $criteria = Criterion::all();
        // Menghitung total bobot untuk divalidasi di view (harus = 1)
        $totalWeight = $criteria->sum('weight'); 
        return view('criteria.index', compact('criteria', 'totalWeight'));
    }

    public function create()
    {
        return view('criteria.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:10|unique:criteria,code',
            'name' => 'required|string|max:50',
            'type' => 'required|in:benefit,cost',
            'weight' => 'required|numeric|min:0|max:1'
        ]);

        Criterion::create($validated);
        return redirect()->route('criteria.index')->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function edit(Criterion $criterion)
    {
        return view('criteria.edit', compact('criterion'));
    }

    public function update(Request $request, Criterion $criterion)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:10|unique:criteria,code,' . $criterion->id,
            'name' => 'required|string|max:50',
            'type' => 'required|in:benefit,cost',
            'weight' => 'required|numeric|min:0|max:1'
        ]);

        $criterion->update($validated);
        return redirect()->route('criteria.index')->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function destroy(Criterion $criterion)
    {
        $criterion->delete();
        return redirect()->route('criteria.index')->with('success', 'Kriteria berhasil dihapus.');
    }
}