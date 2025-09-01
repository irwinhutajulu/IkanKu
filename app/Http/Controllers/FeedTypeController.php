<?php

namespace App\Http\Controllers;

use App\Models\FeedType;
use Illuminate\Http\Request;

class FeedTypeController extends Controller
{
    public function index()
    {
        // order A-Z by name
        $feedTypes = FeedType::orderBy('name', 'asc')->paginate(15);
        return view('feedtypes.index', compact('feedTypes'));
    }

    public function create()
    {
        return view('feedtypes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'weight_per_bag_kg' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        FeedType::create($validated);

        return redirect()->route('feed-types.index')->with('success', 'Pakan berhasil ditambahkan.');
    }

    public function edit(FeedType $feedType)
    {
        return view('feedtypes.edit', compact('feedType'));
    }

    public function update(Request $request, FeedType $feedType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'weight_per_bag_kg' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $feedType->update($validated);

        return redirect()->route('feed-types.index');
    }

    public function destroy(FeedType $feedType)
    {
        $feedType->delete();
        return redirect()->route('feed-types.index');
    }
}