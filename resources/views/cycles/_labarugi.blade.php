@php
    // total pendapatan (harvest)
    $events = $cycle->relationLoaded('harvestEvents') ? $cycle->harvestEvents : $cycle->harvestEvents()->with('sales')->get();
    $allSales = $events->flatMap(function($e){
        return $e->relationLoaded('sales') ? $e->sales : $e->sales()->get();
    });
    $totalRevenue = (float) ($allSales->sum('subtotal_revenue') ?: 0);

    // total biaya pakan (sama logika di _totalpakan)
    $consumptions = $cycle->feedingLogs->flatMap(function($log){
        return $log->stockConsumptions ?? collect();
    });
    $totalFeedCost = 0.0;
    foreach ($consumptions as $c) {
        $qty = (float) ($c->quantity_consumed_kg ?? 0);
        $stock = $c->feedStock ?? null;
        $cost = 0.0;
        if ($stock) {
            $initialKg = (float) ($stock->initial_quantity_kg ?? 0);
            $purchase = $stock->purchaseDetail ?? null;
            if ($purchase && $initialKg > 0) {
                $purchaseTotal = ((float) ($purchase->price_per_bag ?? 0)) * ((float) ($purchase->quantity_bags ?? 0));
                $pricePerKg = $initialKg > 0 ? ($purchaseTotal / $initialKg) : 0;
                $cost = $qty * $pricePerKg;
            } elseif (isset($stock->price_per_kg) && $stock->price_per_kg > 0) {
                $cost = $qty * (float) $stock->price_per_kg;
            }
        }
        $totalFeedCost += $cost;
    }

    // total biaya bibit (sama logika di _totalbibit)
    $totalBibitCost = (float) ($cycle->details->sum(function($d){
        return ((float) ($d->quantity ?? 0)) * ((float) ($d->seed_price_per_pcs ?? 0));
    }) ?: 0);

    $profit = $totalRevenue - ($totalBibitCost + $totalFeedCost);
@endphp

<div class="mt-2 border-t border-gray-100 dark:border-gray-700 pt-3">
    <div class="flex items-center justify-between">
        <div class="text-xs text-gray-500">Laba / Rugi</div>
        <div class="font-medium text-gray-800 dark:text-gray-100">
            @if($profit < 0)
                - Rp {{ number_format(abs($profit), 0, ',', '.') }}
            @else
                Rp {{ number_format($profit, 0, ',', '.') }}
            @endif
        </div>
    </div>
</div>