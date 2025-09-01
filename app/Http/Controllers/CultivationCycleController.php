<?php

namespace App\Http\Controllers;

use App\Models\CultivationCycle;
use App\Models\Pond;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CultivationCycleController extends Controller
{
    public function index(Request $request)
    {
        // urutkan: status 'aktif' dulu, kemudian 'selesai', lalu lainnya;
        // di dalam tiap kelompok urutkan berdasarkan start_date ascending (oldest -> newest)
        $cycles = CultivationCycle::with([
                'pond',
                'details',
                'feedingLogs.stockConsumptions.feedStock.purchaseDetail', // purchaseDetail needed to compute cost
                'feedingLogs.stockConsumptions.feedStock.feedType',
                'harvestEvents.sales'
            ])
            ->orderByRaw("(CASE WHEN status = 'aktif' THEN 0 WHEN status = 'selesai' THEN 1 ELSE 2 END) ASC")
            ->orderBy('start_date', 'asc')
            ->paginate(15);

        return view('cycles.index', compact('cycles'));
    }

    public function create()
    {
        // hanya kolam yang kosong ditampilkan
        $ponds = Pond::where('status', 'Kosong')->orderBy('name')->get();

        return view('cycles.create', compact('ponds'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pond_id' => 'required|exists:ponds,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|string', // hidden default
            'notes' => 'nullable|string',
            'details' => 'required|array|min:1',
            'details.*.fish_name' => 'required|string|max:255',
            'details.*.base_size_cm' => 'nullable|string|max:20',
            'details.*.seed_price_per_pcs' => 'required|numeric|min:0',
            'details.*.quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function() use ($validated) {
            // create cycle
            $cycle = CultivationCycle::create([
                'pond_id' => $validated['pond_id'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'] ?? null,
                'status' => $validated['status'] ?? 'aktif',
                'notes' => $validated['notes'] ?? null,
            ]);

            // prepare details
            $items = [];
            foreach ($validated['details'] as $d) {
                $items[] = [
                    'fish_name' => $d['fish_name'],
                    'base_size_cm' => $d['base_size_cm'] ?? null,
                    'seed_price_per_pcs' => $d['seed_price_per_pcs'],
                    'quantity' => $d['quantity'],
                    'total_seed_cost' => ($d['seed_price_per_pcs'] * $d['quantity']),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // insert details via relation
            $cycle->details()->createMany($items);

            // set pond status to Terisi
            $pond = Pond::find($validated['pond_id']);
            if ($pond) {
                $pond->status = 'Terisi';
                $pond->save();
            }
        });

        return redirect()->route('cycles.index')->with('success', 'Siklus berhasil dibuat.');
    }

    public function show(CultivationCycle $cycle)
    {
        $cycle->load('pond','details');
        return view('cycles.show', ['cycle' => $cycle]);
    }

    public function edit(CultivationCycle $cycle)
    {
        $ponds = Pond::orderBy('name')->get();
        return view('cycles.edit', compact('cycle','ponds'));
    }

    public function update(Request $request, CultivationCycle $cycle)
    {
        $data = $request->validate([
            'pond_id' => 'required|exists:ponds,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:aktif,selesai',
            'notes' => 'nullable|string',
        ]);

        $cycle->update($data);

        return redirect()->route('cycles.index')->with('success', 'Siklus berhasil diperbarui.');
    }

    public function destroy(CultivationCycle $cycle)
    {
        $cycle->delete();
        return redirect()->route('cycles.index')->with('success', 'Siklus dihapus.');
    }
}