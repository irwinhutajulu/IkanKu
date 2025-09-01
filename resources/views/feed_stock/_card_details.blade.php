@if(!empty($lastEntries) && $lastEntries->isNotEmpty())
    @php
        // total sisa (kg) dari semua entri yang ditampilkan
        $totalKg = $lastEntries->reduce(function($carry, $item) {
            return $carry + (float) ($item->current_quantity_kg ?? 0);
        }, 0);
    @endphp

    <div class="mt-2 text-sm text-gray-700 dark:text-gray-300">
        <div class="font-semibold text-xs text-gray-500 mb-1">Total Sisa</div>
        <div class="text-lg font-medium">{{ number_format($totalKg, 2) }} kg</div>
    </div>

    <div class="mt-3 text-sm text-gray-600 dark:text-gray-400">
        <div class="text-xs text-gray-500 mb-2">Detail Pembelian</div>
        <div class="space-y-2">
            @foreach($lastEntries as $entry)
                @php
                    // tanggal entri: gunakan entry_date jika ada, fallback ke created_at
                    $date = $entry->entry_date
                        ? \Illuminate\Support\Carbon::parse($entry->entry_date)->format('Y-m-d')
                        : ($entry->created_at ? \Illuminate\Support\Carbon::parse($entry->created_at)->format('Y-m-d') : '-');

                    // supplier lewat relation purchaseDetail -> purchase -> supplier (atau fallback)
                    $supplier = optional(optional($entry->purchaseDetail)->purchase)->supplier
                        ?? optional($entry->purchaseDetail)->supplier
                        ?? '-';

                    // jumlah dalam satuan "Sak" — ambil dari relation purchaseDetail->quantity_bags jika ada
                    $qtyBagRaw = optional($entry->purchaseDetail)->quantity_bags;
                    if ($qtyBagRaw === null && isset($entry->quantity_bags)) {
                        $qtyBagRaw = $entry->quantity_bags;
                    }
                    // jangan gunakan format sen (tanpa desimal), tampilkan nilai bulat atau '-' jika kosong
                    $qtyBag = $qtyBagRaw !== null ? (int) $qtyBagRaw : '-';
                @endphp

                <div class="flex justify-between items-center text-sm text-gray-700 dark:text-gray-200">
                    <div class="truncate">
                        {{ $date }} &nbsp;&mdash;&nbsp; {{ $supplier }}
                    </div>

                    <div class="text-right font-medium">
                        {{ $qtyBag }} Sak
                    </div>
                </div>
            @endforeach

            @if(isset($sorted) && $sorted->count() > 3)
                <div class="text-xs text-gray-500">+{{ $sorted->count() - 3 }} lainnya</div>
            @endif
        </div>
    </div>
@else
    <div class="mt-3 text-sm text-gray-500">Tidak ada detail masuk.</div>
@endif