@php
    // ambil detail bibit dari siklus (stock bibit saat mulai siklus)
    $details = $cycle->details ?? collect();

    // total jumlah bibit dan biaya (qty * seed_price_per_pcs)
    $totalCount = $details->sum('quantity') ?: 0;
    $totalCost = $details->sum(function($d){
        $qty = (float) ($d->quantity ?? 0);
        $price = (float) ($d->seed_price_per_pcs ?? 0);
        return $qty * $price;
    });
@endphp

<div x-data="{ open: false }" class="mt-4 border-t border-gray-100 dark:border-gray-700 pt-3 text-sm text-gray-700 dark:text-gray-200">
    <div class="flex items-center justify-between">
        <div>
            <div class="text-xs text-gray-500">Total Bibit</div>
            <div class="font-medium text-gray-800 dark:text-gray-100">{{ number_format($totalCount, 0) }} pcs</div>
        </div>

        <div class="flex items-center gap-3">
            <div class="text-right">
                <div class="text-xs text-gray-500">Total Biaya Bibit</div>
                <div class="font-medium text-gray-800 dark:text-gray-100">Rp {{ number_format($totalCost, 0, ',', '.') }}</div>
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
        @if($details->isEmpty())
            <div class="text-sm text-gray-500">Belum ada data bibit untuk siklus ini.</div>
        @else
            <div class="grid grid-cols-1 gap-3">
                @foreach($details as $row)
                    <div class="border rounded-lg p-3 bg-gray-50 dark:bg-gray-900">
                        <div class="flex items-start justify-between">
                            <div>
                                <div class="text-sm font-medium">{{ $row->fish_name ?? '-' }}</div>
                                <div class="text-xs text-gray-500 mt-1">Ukuran: {{ $row->base_size_cm ?? '-' }} cm</div>
                            </div>
                            <div class="text-xs text-gray-500 text-right">
                                {{ number_format($row->quantity ?? 0, 0) }} pcs · Rp {{ number_format(($row->seed_price_per_pcs ?? 0) * ($row->quantity ?? 0), 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>