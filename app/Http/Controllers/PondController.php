<?php

namespace App\Http\Controllers;

use App\Models\Pond;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PondController extends Controller
{
    public function index(Request $request)
    {
        $query = Pond::query();

        if ($q = $request->get('q')) {
            $query->where('name', 'like', "%{$q}%")
                  ->orWhere('location', 'like', "%{$q}%");
        }

        $ponds = $query->orderBy('name')->paginate(15);

        return view('ponds.index', compact('ponds'));
    }

    public function create()
    {
        return view('ponds.create');
    }

    public function store(Request $request)
    {
        // normalisasi status default sebelum validasi
        $status = trim((string) $request->input('status', '')) ?: 'Kosong';
        $request->merge(['status' => $status]);

        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'location'   => 'nullable|string|max:255',
            'area_m2'    => 'required|numeric|min:0',
            'status'     => 'required|in:Terisi,Kosong',
            'latitude'   => 'nullable|numeric',
            'longitude'  => 'nullable|numeric',
        ]);

        Pond::create($validated);

        return redirect()->route('ponds.index')->with('success', 'Kolam berhasil ditambahkan.');
    }

    public function show(Pond $pond)
    {
        return view('ponds.show', compact('pond'));
    }

    public function edit(Pond $pond)
    {
        return view('ponds.edit', compact('pond'));
    }

    public function update(Request $request, Pond $pond)
    {
        // gunakan existing pond->status sebagai fallback, merge sebelum validasi
        $status = trim((string) $request->input('status', $pond->status)) ?: $pond->status;
        $request->merge(['status' => $status]);

        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'location'   => 'nullable|string|max:255',
            'area_m2'    => 'required|numeric|min:0',
            'status'     => 'required|in:Terisi,Kosong',
            'latitude'   => 'nullable|numeric',
            'longitude'  => 'nullable|numeric',
        ]);

        $pond->update($validated);

        return redirect()->route('ponds.index')->with('success', 'Kolam diperbarui.');
    }

    public function destroy(Pond $pond)
    {
        $pond->delete();

        return redirect()->route('ponds.index')->with('success', 'Kolam dihapus.');
    }
}