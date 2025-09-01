<?php
    $first = $items->first();
    $lastDate = $items->max('created_at') ?? $items->max('updated_at');
    $sorted = $items->sortByDesc('created_at')->values();
    $lastEntries = $sorted->take(3);

    // total sisa (kg) dari semua entri untuk jenis pakan ini
    $totalKg = $items->reduce(function($carry, $item) {
        return $carry + (float) ($item->current_quantity_kg ?? 0);
    }, 0.0);
?>

{{-- jangan tampilkan card jika total sisa <= 0 --}}
@if($totalKg > 0)
<div class="rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 p-4 hover:shadow-lg transition">
        <div class="flex items-start justify-between">
            <div>
                <div class="text-xs text-gray-500">Jenis Pakan</div>
                <div class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                    {{ $feedTypeName }}
                </div>
            </div>

            <div class="text-right">
                <div class="text-xs text-gray-500">Update</div>
                <div class="text-sm text-gray-700 dark:text-gray-200">
                    {{ $lastDate ? \Illuminate\Support\Carbon::parse($lastDate)->format('Y-m-d') : '-' }}
                </div>
            </div>
        </div>

        @include('feed_stock._card_details', ['lastEntries' => $lastEntries, 'sorted' => $sorted])
    </a>
</div>
@endif