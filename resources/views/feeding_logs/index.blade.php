<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Pemberian Pakan</h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-4">
                @php
                    // pastikan $cycles tersedia dari controller
                    // sort berdasarkan nama kolam (fallback ke pond_name / pond_id)
                    $sortedCycles = collect($cycles ?? [])->sortBy(function($c){
                        return optional($c->pond)->name ?? ($c->pond_name ?? ('Kolam #' . ($c->pond_id ?? '')) );
                    });
                @endphp

                @if($sortedCycles->isEmpty())
                    <div class="py-8 text-center text-gray-500">Belum ada siklus aktif.</div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($sortedCycles as $cycle)
                            @php
                                $pondName = optional($cycle->pond)->name ?? ($cycle->pond_name ?? ('Kolam #' . ($cycle->pond_id ?? '-')));
                                // cari field tanggal tebar yang mungkin ada pada model
                                $dateField = $cycle->stocking_date ?? $cycle->start_date ?? $cycle->seeding_date ?? $cycle->tebar_date ?? null;
                                $dateText = $dateField ? \Illuminate\Support\Carbon::parse($dateField)->format('Y-m-d') : '-';
                            @endphp

                            <a href="{{ route('feeding-logs.create', ['cycle_id' => $cycle->id]) }}" class="block p-4 border hover:shadow-lg rounded-lg bg-gray-50 dark:bg-gray-900 border-gray-200 dark:border-gray-700 transition">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ $pondName }}</div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <div class="text-xs text-gray-500">Tanggal Tebar</div>
                                    <div class="text-sm text-gray-700 dark:text-gray-200">{{ $dateText }}</div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>