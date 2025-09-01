<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Models\HarvestEvent;
use App\Models\HarvestSale;
use App\Models\Buyer;
use App\Models\CultivationCycle;

class HarvestEventController extends Controller
{
    public function __construct()
    {
        // pastikan controller memakai middleware auth
        $this->middleware('auth');
    }

    // index: hanya untuk siklus yang status = 'aktif'
    public function index(Request $request)
    {
        $events = HarvestEvent::with(['cycle.pond', 'sales.buyer', 'user'])
            ->whereHas('cycle', function ($q) {
                $q->where('status', 'aktif');
            })
            ->orderByDesc('event_date')
            ->paginate(15);

        return view('harvest_events.index', compact('events'));
    }

    public function create()
    {
        $cycles = CultivationCycle::with('pond')
            ->where('status', 'aktif')
            ->orderBy('start_date', 'desc')
            ->get();

        // daftar nama pembeli dari history, urut A-Z (dipakai sebagai suggestions)
        $buyers = Buyer::orderBy('name')->pluck('name')->toArray();

        return view('harvest_events.create', compact('cycles', 'buyers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cycle_id' => 'required|exists:cultivation_cycles,id',
            'user_id' => 'required|exists:users,id',
            'event_date' => 'required|date',
            'notes' => 'nullable|string',
            'selesai_panen' => 'nullable|in:yes,no',
            'sales' => 'required|array|min:1',
            'sales.*.buyer_id' => 'nullable|exists:buyers,id',
            'sales.*.buyer_name' => 'nullable|string',
            'sales.*.species' => 'nullable|string',
            'sales.*.fish_grade' => 'required|string',
            'sales.*.weight_kg' => 'required|numeric|min:0.01',
            'sales.*.price_per_kg' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($data) {
                $harvest = HarvestEvent::create([
                    'cycle_id' => $data['cycle_id'],
                    'user_id' => $data['user_id'],
                    'event_date' => Carbon::parse($data['event_date'])->toDateString(),
                    'notes' => $data['notes'] ?? null,
                    'selesai_panen' => $data['selesai_panen'] ?? 'no',
                ]);

                foreach ($data['sales'] as $s) {
                    $buyerId = $s['buyer_id'] ?? null;
                    if (!$buyerId && !empty($s['buyer_name'])) {
                        $buyer = Buyer::firstOrCreate(['name' => $s['buyer_name']]);
                        $buyerId = $buyer->id;
                    }

                    HarvestSale::create([
                        'harvest_event_id' => $harvest->id,
                        'buyer_id' => $buyerId,
                        'species' => $s['species'] ?? null,
                        'fish_grade' => $s['fish_grade'] ?? null,
                        'weight_kg' => (float) ($s['weight_kg'] ?? 0),
                        'price_per_kg' => (float) ($s['price_per_kg'] ?? 0),
                        'subtotal_revenue' => round(((float) ($s['weight_kg'] ?? 0)) * ((float) ($s['price_per_kg'] ?? 0)), 2),
                    ]);
                }

                // Jika selesai_panen = yes: set cycle end_date = event_date dan status = 'Selesai'
                if (($data['selesai_panen'] ?? 'no') === 'yes') {
                    $cycle = CultivationCycle::find($data['cycle_id']);
                    if ($cycle) {
                        $cycle->end_date = Carbon::parse($data['event_date'])->toDateString();
                        // gunakan value yang sesuai dengan CHECK constraint di DB (mis. 'selesai')
                        $cycle->status = 'selesai';
                        $cycle->save();
                    }
                }
            }, 5);
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }

        return redirect()->route('harvest-events.index')->with('success', 'Harvest event tersimpan.');
    }

    public function show(HarvestEvent $harvestEvent)
    {
        $harvest = $harvestEvent->load(['cycle.pond', 'sales.buyer', 'user']);
        return view('harvest_events.show', compact('harvest'));
    }

    /**
     * AJAX: kembalikan daftar species (fish_name) untuk cycle tertentu
     */
    public function speciesByCycle(CultivationCycle $cycle)
    {
        $names = $cycle->details()->pluck('fish_name')->unique()->values();
        return response()->json($names);
    }
}