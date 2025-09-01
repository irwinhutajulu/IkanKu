<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\FeedStock;
use App\Models\FeedType;
use App\Models\FeedingLog;
use App\Models\StockConsumptionLog;
use App\Models\CultivationCycle;

class FeedingLogController extends Controller
{
    public function index()
    {
        // ambil siklus dengan status 'active', eager-load pond, lalu sort berdasarkan nama kolam
        $cycles = CultivationCycle::active()
            ->with('pond')
            ->get()
            ->sortBy(function ($c) {
                return optional($c->pond)->name ?? '';
            })
            ->values();

        return view('feeding_logs.index', compact('cycles'));
    }

    public function create(Request $request)
    {
        // kirim semua cycles supaya view bisa menampilkan/select cycle yang diklik
        $cycles = \App\Models\CultivationCycle::with('pond')->get();
        $feedTypes = \App\Models\FeedType::orderBy('name')->get();

        return view('feeding_logs.create', compact('cycles', 'feedTypes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cycle_id' => 'required|exists:cultivation_cycles,id',
            'user_id' => 'required|exists:users,id',
            'log_time' => 'nullable|date',
            'notes' => 'nullable|string',
            'feed_type_id' => 'required|exists:feed_types,id',
            'total_quantity_kg' => 'required|numeric|min:0.01',
        ]);

        $feedTypeId = (int) $data['feed_type_id'];
        $wanted = (float) $data['total_quantity_kg'];

        try {
            DB::transaction(function () use ($data, $feedTypeId, $wanted, &$feeding) {
                // create feeding log with temporary total 0
                $feeding = FeedingLog::create([
                    'cycle_id' => $data['cycle_id'],
                    'user_id' => $data['user_id'],
                    'log_time' => $data['log_time'] ?? now(),
                    'notes' => $data['notes'] ?? null,
                    'total_quantity_kg' => 0,
                ]);

                $remaining = $wanted;
                $totalTaken = 0;

                // select FIFO batches for the feed type and lock rows for update
                $batches = FeedStock::where('feed_type_id', $feedTypeId)
                    ->where('current_quantity_kg', '>', 0)
                    ->orderBy('entry_date')
                    ->lockForUpdate()
                    ->get();

                foreach ($batches as $batch) {
                    if ($remaining <= 0) break;

                    $available = (float) $batch->current_quantity_kg;
                    if ($available <= 0) continue;

                    $take = min($available, $remaining);

                    // create consumption log
                    StockConsumptionLog::create([
                        'feeding_log_id' => $feeding->id,
                        'feed_stock_id' => $batch->id,
                        'quantity_consumed_kg' => $take,
                    ]);

                    // decrement batch stock
                    $batch->current_quantity_kg = $available - $take;
                    $batch->save();

                    $remaining -= $take;
                    $totalTaken += $take;
                }

                if ($remaining > 0.000001) {
                    // not enough stock — rollback by throwing
                    throw new \RuntimeException('Stok tidak cukup untuk pakan yang dipilih.');
                }

                // update feeding total
                $feeding->total_quantity_kg = $totalTaken;
                $feeding->save();
            }, 5); // retry up to 5 times on deadlock
        } catch (\Throwable $e) {
            return back()
                ->withErrors(['total_quantity_kg' => $e->getMessage() ?: 'Gagal menyimpan feeding log'])
                ->withInput();
        }

        return redirect()->route('feeding-logs.index')->with('success', 'Feeding log tersimpan dan stok teralokasi (FIFO).');
    }

    public function show(FeedingLog $feedingLog)
    {
        $feedingLog->load(['cycle', 'user']);
        return view('feeding_logs.show', compact('feedingLog'));
    }

    public function edit(FeedingLog $feedingLog)
    {
        $cycles = CultivationCycle::orderBy('id', 'desc')->get();
        $users = User::orderBy('name')->get();
        return view('feeding_logs.edit', compact('feedingLog', 'cycles', 'users'));
    }

    public function update(Request $request, FeedingLog $feedingLog)
    {
        $data = $request->validate([
            'cycle_id' => ['required', 'exists:cultivation_cycles,id'],
            'user_id' => ['required', 'exists:users,id'],
            'log_time' => ['required', 'date'],
            'total_quantity_kg' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
        ]);

        $feedingLog->update($data);

        return redirect()->route('feeding-logs.index')->with('success', 'Feeding log updated.');
    }

    public function destroy(FeedingLog $feedingLog)
    {
        $feedingLog->delete();
        return redirect()->route('feeding-logs.index')->with('success', 'Feeding log deleted.');
    }
}