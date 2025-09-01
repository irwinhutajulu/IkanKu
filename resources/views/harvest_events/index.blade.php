<x-app-layout>
    <style>[x-cloak]{display:none!important}</style>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Panen / Harvest Events') }}
            </h2>

            <div class="flex items-center space-x-3">
                <a href="{{ route('harvest-events.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-md shadow-sm transition text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Panen
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-4">
                @forelse($events as $event)
                    @php
                        $date = $event->event_date ? \Carbon\Carbon::parse($event->event_date) : null;
                        $totalKg = (float) $event->sales->sum('weight_kg');
                        $totalRevenue = (float) $event->sales->sum('subtotal_revenue');
                    @endphp

                    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-4 flex flex-col">
                        <div class="flex items-start justify-between">
                            <div>
                                <div class="text-sm text-gray-500">Siklus: {{ optional($event->cycle)->id ? (optional($event->cycle->pond)->name ?? "Cycle #{$event->cycle->id}") : '-' }}</div>
                                <div class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                                    {{ $date ? $date->format('Y-m-d') : '-' }}
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                    {{ optional($event->user)->name ?? '-' }}
                                </div>

                                <div class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                    <span class="font-medium">Total Berat:</span>
                                    <span class="ml-1">{{ number_format($totalKg, 2) }} kg</span>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="text-right">
                                    @if(($event->selesai_panen ?? 'no') === 'yes')
                                        <div class="inline-flex items-center px-2 py-1 rounded-full bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100 text-xs font-medium">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Selesai
                                        </div>
                                    @else
                                        <div class="inline-flex items-center px-2 py-1 rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-100 text-xs font-medium">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3" />
                                            </svg>
                                            Aktif
                                        </div>
                                    @endif
                                </div>

                                <div class="text-right">
                                    <div class="text-sm text-gray-600 dark:text-gray-300">Pendapatan</div>
                                    <div class="font-medium text-gray-800 dark:text-gray-100">Rp {{ number_format($totalRevenue,0,',','.') }}</div>
                                </div>
                            </div>
                        </div>

                        @if($event->sales && $event->sales->count())
                            <div class="mt-3 border-t border-gray-100 dark:border-gray-700 pt-3 text-sm text-gray-700 dark:text-gray-200">
                                @foreach($event->sales->take(3) as $s)
                                    <div class="flex items-center justify-between py-1">
                                        <div class="truncate">
                                            <span class="font-medium">{{ optional($s->buyer)->name ?? ($s->buyer_name ?? '-') }}</span>
                                            <span class="text-xs text-gray-500 ml-2">· {{ $s->fish_grade ?? '-' }}</span>
                                        </div>
                                        <div class="text-right text-xs text-gray-500">
                                            {{ number_format($s->weight_kg,2) }} kg · Rp {{ number_format($s->price_per_kg,0,',','.') }}
                                        </div>
                                    </div>
                                @endforeach

                                @if($event->sales->count() > 3)
                                    <div class="text-xs text-gray-500 mt-1">+{{ $event->sales->count() - 3 }} item lainnya</div>
                                @endif
                            </div>
                        @else
                            <div class="mt-3 text-sm text-gray-500 dark:text-gray-400">Belum ada penjualan tercatat.</div>
                        @endif
                    </div>
                @empty
                    <div class="py-8 text-center text-gray-500 dark:text-gray-400">
                        Belum ada data panen.
                    </div>
                @endforelse

                <div class="mt-4">
                    {{ $events->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>