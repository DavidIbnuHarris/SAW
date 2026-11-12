<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use Illuminate\Http\Request;

class ProviderController extends Controller
{
    public function index()
    {
        $providers = Provider::all();
        return view('providers.index', compact('providers'));
    }

    public function create()
    {
        return view('providers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:10|unique:providers,code',
            'name' => 'required|string|max:50|unique:providers,name',
            'description' => 'nullable|string'
        ]);

        Provider::create($validated);
        return redirect()->route('providers.index')->with('success', 'Provider berhasil ditambahkan.');
    }

    public function edit(Provider $provider)
    {
        return view('providers.edit', compact('provider'));
    }

    public function update(Request $request, Provider $provider)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:10|unique:providers,code,' . $provider->id,
            'name' => 'required|string|max:50|unique:providers,name,' . $provider->id,
            'description' => 'nullable|string'
        ]);

        $provider->update($validated);
        return redirect()->route('providers.index')->with('success', 'Provider berhasil diperbarui.');
    }

    public function destroy(Provider $provider)
    {
        $provider->delete();
        return redirect()->route('providers.index')->with('success', 'Provider berhasil dihapus.');
    }
}