<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\FeedPurchase;
use App\Models\FeedPurchaseDetail;
use App\Models\FeedStock;
use App\Models\FeedType;

class FeedPurchaseController extends Controller
{
    public function index()
    {
        $purchases = FeedPurchase::with('details.feedType')
            ->orderBy('purchase_date', 'desc')
            ->paginate(15);

        return view('feed_purchases.index', compact('purchases'));
    }

    public function create()
    {
        $feedTypes = FeedType::orderBy('name')->get();

        // ambil daftar supplier unik dari tabel feed_purchases (pastikan nama model/table benar)
        $suppliers = FeedPurchase::query()
            ->whereNotNull('supplier')
            ->pluck('supplier')
            ->map(fn($s) => trim($s))
            ->filter()
            ->unique()
            ->values()
            ->all();

        // beberapa view menggunakan $supplierList, beberapa menggunakan $suppliers — kirim keduanya
        $supplierList = $suppliers;

        return view('feed_purchases.create', compact('feedTypes', 'suppliers', 'supplierList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'purchase_date' => 'required|date',
            'supplier'      => 'nullable|string',
            'notes'         => 'nullable|string',
            'details'       => 'required|array|min:1',
            'details.*.feed_type_id'   => 'required|exists:feed_types,id',
            'details.*.quantity_bags'  => 'required|numeric|min:0',
            'details.*.price_per_bag'  => 'required|numeric|min:0',
        ]);

        // hitung total cost sebelum insert master
        $totalCost = array_reduce($data['details'], function ($sum, $d) {
            $qty   = isset($d['quantity_bags']) ? (float) $d['quantity_bags'] : 0;
            $price = isset($d['price_per_bag']) ? (float) $d['price_per_bag'] : 0;
            return $sum + ($qty * $price);
        }, 0.0);

        \DB::transaction(function () use ($data, $totalCost) {
            $purchase = \App\Models\FeedPurchase::create([
                'purchase_date' => $data['purchase_date'],
                'supplier'      => $data['supplier'] ?? null,
                'notes'         => $data['notes'] ?? null,
                'total_cost'    => $totalCost,
            ]);

            foreach ($data['details'] as $d) {
                $detail = $purchase->details()->create([
                    'feed_type_id'   => $d['feed_type_id'],
                    'quantity_bags'  => $d['quantity_bags'],
                    'price_per_bag'  => $d['price_per_bag'],
                ]);

                // ambil berat per sak dari feed_types.weight_per_bag_kg
                $feedType = \App\Models\FeedType::find($d['feed_type_id']);
                $weightPerBagKg = $feedType->weight_per_bag_kg ?? 0;
                $qtyKg = ($d['quantity_bags'] ?? 0) * $weightPerBagKg;

                // buat entry feed_stock
                \App\Models\FeedStock::create([
                    'purchase_detail_id'  => $detail->id,
                    'feed_type_id'        => $d['feed_type_id'],
                    'initial_quantity_kg' => $qtyKg,
                    'current_quantity_kg' => $qtyKg,
                    'entry_date'          => $purchase->purchase_date,
                ]);
            }
        });

        return redirect()->route('feed-purchases.index')->with('success', 'Pembelian tersimpan dan stok diperbarui.');
    }

    public function show(FeedPurchase $feedPurchase)
    {
        $feedPurchase->load('details.feedType');
        return view('feed_purchases.show', ['purchase' => $feedPurchase]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FeedPurchase $feed_purchase)
    {
        // ensure view variable matches what the Blade expects ($purchase)
        $purchase = $feed_purchase->load(['details.feedType']);

        // feed types for the details select
        $feedTypes = FeedType::orderBy('name')->get();

        // suppliers list for the supplier select/autocomplete
        $suppliers = FeedPurchase::query()
            ->whereNotNull('supplier')
            ->pluck('supplier')
            ->map(fn($s) => trim($s))
            ->filter()
            ->unique()
            ->values()
            ->all();

        return view('feed_purchases.edit', compact('purchase', 'feedTypes', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FeedPurchase $feed_purchase)
    {
        $data = $request->validate([
            'purchase_date' => ['required', 'date'],
            'supplier' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'details' => ['required', 'array', 'min:1'],
            'details.*.feed_type_id' => ['required', 'integer', 'exists:feed_types,id'],
            'details.*.quantity_bags' => ['nullable', 'numeric', 'min:0'],
            'details.*.price_per_bag' => ['nullable', 'numeric', 'min:0'],
        ]);

        $incomingDetails = $data['details'] ?? [];

        DB::transaction(function () use ($feed_purchase, $data, $incomingDetails) {
                // ambil snapshot old details sebelum membuat yang baru
                $oldDetails = $feed_purchase->details()->get(['id', 'feed_type_id'])->map(function ($d) {
                    return ['id' => $d->id, 'feed_type_id' => $d->feed_type_id];
                })->toArray();

                // siapkan items baru dari request
                $items = array_map(function ($d) {
                    return [
                        'feed_type_id'   => (int) ($d['feed_type_id'] ?? 0),
                        'quantity_bags'  => isset($d['quantity_bags']) ? $d['quantity_bags'] : 0,
                        'price_per_bag'  => isset($d['price_per_bag']) ? $d['price_per_bag'] : 0,
                    ];
                }, $incomingDetails);

                // buat details baru terlebih dahulu (agar dapatkan id baru)
                $created = [];
                if (!empty($items)) {
                    $created = $feed_purchase->details()->createMany($items); // Collection
                }

                // mapping otomatis: match berdasarkan feed_type_id (first-match, satu2)
                $oldPool = collect($oldDetails);
                $mapping = []; // old_id => new_id
                foreach ($created as $new) {
                    $match = $oldPool->firstWhere('feed_type_id', $new->feed_type_id);
                    if ($match) {
                        $mapping[$match['id']] = $new->id;
                        // remove used old from pool
                        $oldPool = $oldPool->reject(fn($v) => $v['id'] == $match['id']);
                    }
                }

                // update feed_stock untuk setiap mapping
                foreach ($mapping as $oldId => $newId) {
                    FeedStock::where('purchase_detail_id', $oldId)->update(['purchase_detail_id' => $newId]);
                }

                // any old ids left (tidak termapping) -> hapus feed_stock terkait
                $allOldIds = collect($oldDetails)->pluck('id')->all();
                $mappedOldIds = array_keys($mapping);
                $remainingOldIds = array_values(array_diff($allOldIds, $mappedOldIds));
                if (!empty($remainingOldIds)) {
                    FeedStock::whereIn('purchase_detail_id', $remainingOldIds)->delete();
                }

                // hapus semua old details karena sudah digantikan oleh yang baru
                if (!empty($allOldIds)) {
                    FeedPurchaseDetail::whereIn('id', $allOldIds)->delete();
                }

                // recalculate total cost dari items yang dibuat
                $total = array_reduce($items, function ($carry, $it) {
                    $qty = (float) ($it['quantity_bags'] ?? 0);
                    $price = (float) ($it['price_per_bag'] ?? 0);
                    return $carry + ($qty * $price);
                }, 0.0);

                // update purchase header
                $feed_purchase->update([
                    'purchase_date' => $data['purchase_date'],
                    'supplier' => $data['supplier'] ?? null,
                    'notes' => $data['notes'] ?? null,
                    'total_cost' => $total,
                ]);
             });

        return redirect()->route('feed-purchases.index')
            ->with('success', 'Pembelian berhasil diperbarui.');
    }

    public function destroy(FeedPurchase $feedPurchase)
    {
        $feedPurchase->delete();
        return redirect()->route('feed-purchases.index')->with('success', 'Pembelian pakan dihapus.');
    }
}