@php
    // collect all stock consumption rows for this cycle (already eager-loaded)
    $consumptions = $cycle->feedingLogs->flatMap(function($log){
        return $log->stockConsumptions ?? collect();
    });

    // accumulate per feed type: total kg and total cost (use plain array)
    $byFeedType = [];
    foreach ($consumptions as $c) {
        $typeName = optional(optional($c->feedStock)->feedType)->name ?? 'Unknown';
        $qty = (float) ($c->quantity_consumed_kg ?? 0);

        // compute cost for this consumption
        $cost = 0.0;
        $stock = $c->feedStock;
        if ($stock) {
            $initialKg = (float) ($stock->initial_quantity_kg ?? 0);
            $purchase = $stock->purchaseDetail ?? null;

            if ($purchase && $initialKg > 0) {
                $purchaseTotal = ((float) ($purchase->price_per_bag ?? 0)) * ((float) ($purchase->quantity_bags ?? 0));
                $pricePerKg = $initialKg > 0 ? ($purchaseTotal / $initialKg) : 0;
                $cost = $qty * $pricePerKg;
            } else {
                if (isset($stock->price_per_kg) && $stock->price_per_kg > 0) {
                    $cost = $qty * (float) $stock->price_per_kg;
                }
            }
        }

        if (!isset($byFeedType[$typeName])) {
            $byFeedType[$typeName] = ['qty' => 0.0, 'cost' => 0.0];
        }

        $byFeedType[$typeName]['qty'] = ($byFeedType[$typeName]['qty'] ?? 0) + $qty;
        $byFeedType[$typeName]['cost'] = ($byFeedType[$typeName]['cost'] ?? 0) + $cost;
    }

    $totalFeedKg = collect($byFeedType)->sum('qty');
    $totalFeedCost = collect($byFeedType)->sum('cost');
@endphp

<div x-data="{ open: false }" class="mt-4 border-t border-gray-100 dark:border-gray-700 pt-3 text-sm text-gray-700 dark:text-gray-200">
    <div class="flex items-center justify-between">
        <div>
            <div class="text-xs text-gray-500">Total Pakan</div>
            <div class="font-medium text-gray-800 dark:text-gray-100">{{ number_format($totalFeedKg, 2) }} kg</div>
        </div>
        <div class="flex items-center gap-3">
            <div class="text-right">
                <div class="text-xs text-gray-500">Total Biaya Pakan</div>
                <div class="font-medium text-gray-800 dark:text-gray-100">Rp {{ number_format($totalFeedCost, 0, ',', '.') }}</div>
            </div>

            <button type="button" @click="open = !open"
                    class="ml-3 inline-flex items-center gap-2 px-3 py-1 bg-gray-100 dark:bg-gray-800 rounded text-sm">
                <span x-text="open ? 'Tutup' : 'Detail'"></span>
                <svg xmlns="http://www.w3.org/2000/svg" :class="open ? 'transform rotate-180' : ''" class="h-4 w-4 text-gray-600 dark:text-gray-300 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
        </div>
    </div>

    <div x-show="open" x-cloak x-transition class="mt-3 space-y-4">
        @if(empty($byFeedType))
            <div class="text-sm text-gray-500">Belum ada data pakan untuk siklus ini.</div>
        @else
            <div class="grid grid-cols-1 gap-3">
                @foreach($byFeedType as $type => $vals)
                    <div class="border rounded-lg p-3 bg-gray-50 dark:bg-gray-900">
                        <div class="flex items-start justify-between">
                            <div>
                                <div class="text-sm font-medium">{{ $type }}</div>
                                <div class="text-xs text-gray-500 mt-1">Detail pakan</div>
                            </div>
                            <div class="text-xs text-gray-500 text-right">
                                {{ number_format($vals['qty'] ?? 0, 2) }} kg · Rp {{ number_format($vals['cost'] ?? 0, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>