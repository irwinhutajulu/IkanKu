<?php

namespace App\Http\Controllers;

use App\Models\CycleDetail;
use App\Models\CultivationCycle;
use Illuminate\Http\Request;

class CycleDetailController extends Controller
{
    public function store(Request $request, CultivationCycle $cycle)
    {
        $data = $request->validate([
            'fish_name' => 'required|string|max:255',
            'base_size_cm' => 'required|string|max:20',
            'seed_price_per_pcs' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
        ]);

        $data['total_seed_cost'] = $data['seed_price_per_pcs'] * $data['quantity'];
        $data['cycle_id'] = $cycle->id;

        CycleDetail::create($data);

        return redirect()->route('cycles.show', $cycle)->with('success', 'Detail siklus ditambahkan.');
    }

    public function update(Request $request, CycleDetail $detail)
    {
        $data = $request->validate([
            'fish_name' => 'required|string|max:255',
            'base_size_cm' => 'required|string|max:20',
            'seed_price_per_pcs' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
        ]);

        $data['total_seed_cost'] = $data['seed_price_per_pcs'] * $data['quantity'];

        $detail->update($data);

        return redirect()->route('cycles.show', $detail->cycle_id)->with('success', 'Detail siklus diperbarui.');
    }

    public function destroy(CycleDetail $detail)
    {
        $cycleId = $detail->cycle_id;
        $detail->delete();
        return redirect()->route('cycles.show', $cycleId)->with('success', 'Detail siklus dihapus.');
    }
}