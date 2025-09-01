<x-app-layout>
    <style>[x-cloak]{display:none!important}</style>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Siklus Budidaya') }}
            </h2>

            <div class="flex items-center space-x-3">
                <form method="GET" action="{{ route('cycles.index') }}" class="hidden sm:flex items-center">
                    <input name="q" type="search" placeholder="Cari pond / catatan..."
                        value="{{ request('q') }}"
                        class="px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-primary" />
                </form>

                <a href="{{ route('cycles.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-md shadow-sm transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Siklus
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-4">
                @forelse($cycles as $cycle)
                    @php
                        $start = $cycle->start_date ? \Carbon\Carbon::parse($cycle->start_date) : null;
                        $end = $cycle->end_date ? \Carbon\Carbon::parse($cycle->end_date) : null;
                        $reference = ($cycle->status === 'selesai' && $end) ? $end : \Carbon\Carbon::now();
                        $usiaDays = $start ? max(0, (int) floor($start->floatDiffInDays($reference))) : null;
                    @endphp

                    <div x-data="{ open: false }" class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-4 flex flex-col">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-4">
                                <div class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                                    {{ $start ? $start->format('Y-m-d') : '-' }}
                                </div>
                                <div class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                                    {{ optional($cycle->pond)->name ?? '-' }}
                                </div>
                            </div>
 
                            <div class="flex items-start gap-3">
                                <div class="text-right">
                                    @if(($cycle->status ?? '') === 'selesai')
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

                                <div class="relative">
                                    <x-dropdown align="right" width="48">
                                        <x-slot name="trigger">
                                            <button class="inline-flex items-center p-2 text-gray-500 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 rounded focus:outline-none">
                                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v.01M12 12v.01M12 18v.01" />
                                                </svg>
                                            </button>
                                        </x-slot>

                                        <x-slot name="content">
                                            <a href="{{ route('cycles.edit', $cycle) }}" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700">
                                                {{ __('Edit') }}
                                            </a>

                                            <form method="POST" action="{{ route('cycles.destroy', $cycle) }}" onsubmit="return confirm('Yakin hapus?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                                                    {{ __('Hapus') }}
                                                </button>
                                            </form>
                                        </x-slot>
                                    </x-dropdown>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 text-sm text-gray-600 dark:text-gray-300">
                            <span class="font-medium">Usia:</span>
                            <span class="ml-1">
                                @if($usiaDays !== null)
                                    {{ $usiaDays }} hari
                                @else
                                    -
                                @endif
                            </span>
                        </div>

                        {{-- toggle detail --}}
                        <div class="flex items-center">
                            <button type="button" @click="open = !open"
                                class="inline-flex items-center gap-2 px-3 py-1 bg-gray-100 dark:bg-gray-800 rounded text-sm">
                                <span x-text="open ? 'Tutup' : 'Detail'"></span>
                                <svg xmlns="http://www.w3.org/2000/svg" :class="open ? 'transform rotate-180' : ''" class="h-4 w-4 text-gray-600 dark:text-gray-300 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </div>

                        <div x-show="open" x-cloak x-transition class="mt-3 space-y-3">
                            @include('cycles._totalpakan', ['cycle' => $cycle])
                            @include('cycles._totalbibit', ['cycle' => $cycle])
                            @include('cycles._totalpanen', ['cycle' => $cycle])
                            @include('cycles._labarugi', ['cycle' => $cycle])
                         </div>
                      </div>
                 @empty
                    <div class="py-8 text-center text-gray-500 dark:text-gray-400">
                        Belum ada data siklus.
                    </div>
                @endforelse

                <div class="mt-4">
                    {{ $cycles->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>