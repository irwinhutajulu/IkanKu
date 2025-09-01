@php
    // ambil semua HarvestSales untuk siklus ini (pastikan relation ada)
    $events = $cycle->relationLoaded('harvestEvents') ? $cycle->harvestEvents : $cycle->harvestEvents()->with('sales')->get();
    $allSales = $events->flatMap(function($e){
        return $e->relationLoaded('sales') ? $e->sales : $e->sales()->get();
    });

    $totalWeight = $allSales->sum('weight_kg') ?: 0;
    $totalRevenue = $allSales->sum('subtotal_revenue') ?: 0;

    // grades yang dipakai
    $grades = ['Daging','Galon','Bibit'];

    // group by species (fallback 'Unknown')
    $bySpecies = $allSales->groupBy(function($s){
        return trim((string) ($s->species ?? '')) !== '' ? $s->species : 'Unknown';
    })->map(function($sales, $species) use ($grades) {
        $totalW = $sales->sum('weight_kg');
        $totalR = $sales->sum('subtotal_revenue');
        $byGrade = collect($grades)->mapWithKeys(function($g) use ($sales) {
            return [$g => [
                'weight' => $sales->where('fish_grade', $g)->sum('weight_kg'),
                'revenue' => $sales->where('fish_grade', $g)->sum('subtotal_revenue'),
            ]];
        });
        return [
            'species' => $species,
            'weight' => $totalW,
            'revenue' => $totalR,
            'grades' => $byGrade,
        ];
    });
@endphp

<div x-data="{ open: false }" class="mt-4 border-t border-gray-100 dark:border-gray-700 pt-3 text-sm text-gray-700 dark:text-gray-200">
    <div class="flex items-center justify-between">
        <div>
            <div class="text-xs text-gray-500">Total Panen</div>
            <div class="font-medium text-gray-800 dark:text-gray-100">{{ number_format($totalWeight, 2) }} kg</div>
        </div>

        <div class="flex items-center gap-3">
            <div class="text-right">
                <div class="text-xs text-gray-500">Total Pendapatan</div>
                <div class="font-medium text-gray-800 dark:text-gray-100">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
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
        @if($bySpecies->isEmpty())
            <div class="text-sm text-gray-500">Belum ada data panen untuk siklus ini.</div>
        @else
            @foreach($bySpecies as $idx => $sp)
                <div x-data="{ openSpecies: false }" class="border rounded-lg p-3 bg-gray-50 dark:bg-gray-900">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-sm font-medium">{{ $sp['species'] }}</div>
                            <div class="text-xs text-gray-500 mt-1">Total: {{ number_format($sp['weight'], 2) }} kg · Rp {{ number_format($sp['revenue'], 0, ',', '.') }}</div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="text-xs text-gray-500">
                                {{ collect($sp['grades'])->filter(fn($g) => $g['weight'] > 0)->count() }} grade
                            </div>

                            <button type="button" @click="openSpecies = !openSpecies"
                                    class="ml-3 inline-flex items-center gap-2 px-2 py-1 bg-gray-100 dark:bg-gray-800 rounded text-xs">
                                <span x-text="openSpecies ? 'Tutup' : 'Rincian'"></span>
                                <svg xmlns="http://www.w3.org/2000/svg" :class="openSpecies ? 'transform rotate-180' : ''" class="h-4 w-4 text-gray-600 dark:text-gray-300 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div x-show="openSpecies" x-cloak x-transition class="mt-3 grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @foreach($sp['grades'] as $grade => $vals)
                            <div class="bg-white dark:bg-gray-800 rounded p-2 text-sm">
                                <div class="font-medium">{{ $grade }}</div>
                                <div class="text-xs text-gray-500 mt-1">Berat: {{ number_format($vals['weight'] ?? 0, 2) }} kg</div>
                                <div class="text-xs text-gray-500">Pendapatan: Rp {{ number_format($vals['revenue'] ?? 0, 0, ',', '.') }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>