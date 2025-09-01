<x-app-layout>
    <style>[x-cloak]{display:none!important}</style>

    <x-slot name="header">
        @php
            $cycles = $cycles ?? collect();
            $feedTypes = $feedTypes ?? collect();
            $selectedCycle = old('cycle_id', request('cycle_id'));
            $cycle = $selectedCycle ? $cycles->firstWhere('id', (int)$selectedCycle) : null;
            $pondName = $cycle ? (optional($cycle->pond)->name ?? 'Kolam #' . ($cycle->pond_id ?? $cycle->id)) : 'Tambah Feeding Log';
        @endphp

        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $pondName }}
            </h2>

            <a href="{{ route('feeding-logs.index') }}" class="inline-flex items-center gap-0 px-3 py-2 bg-gray-100 dark:bg-gray-800 text-sm rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-700 dark:text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                <span class="ml-1 text-sm text-gray-700 dark:text-gray-200">Kembali</span>
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-md sm:rounded-lg p-6">

                <form action="{{ route('feeding-logs.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        @php $selectedCycleId = old('cycle_id', request('cycle_id')); @endphp

                        @if($selectedCycleId)
                            {{-- hide input so user cannot change it; do not display anything --}}
                            <input type="hidden" name="cycle_id" value="{{ $selectedCycleId }}">
                        @else
                            {{-- fallback to selectable dropdown when no cycle_id provided --}}
                            <select name="cycle_id" required class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:ring-primary">
                                <option value="">Pilih cycle...</option>
                                @foreach($cycles as $c)
                                    <option value="{{ $c->id }}" {{ ((string)$selectedCycleId === (string)$c->id) ? 'selected' : '' }}>
                                        {{ optional($c->pond)->name ?? "Cycle #{$c->id}" }} — {{ $c->start_date }}
                                    </option>
                                @endforeach
                            </select>
                            @error('cycle_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Tipe Pakan</label>

                        @php
                            // Filter feed types by total remaining stock > 0.
                            // We try a few common field names on feed_stock for "remaining" values.
                            $availableFeedTypes = $feedTypes->filter(function($ft){
                                // try relation first if preloaded
                                $stocks = $ft->relationLoaded('feedStocks') ? $ft->feedStocks : null;
                                if ($stocks === null) {
                                    // fallback: query feed_stock table by feed_type_id
                                    $stocks = \App\Models\FeedStock::where('feed_type_id', $ft->id)->get();
                                }

                                $totalRemaining = $stocks->sum(function($s){
                                    return (float) (
                                        $s->remaining_quantity_kg ??
                                        $s->quantity_remaining ??
                                        $s->remaining_kg ??
                                        $s->available_quantity_kg ??
                                        $s->current_quantity_kg ??
                                        $s->current_quantity ??
                                        $s->quantity_kg ??
                                        0
                                    );
                                });

                                return $totalRemaining > 0;
                            })->values();
                        @endphp

                        @if($availableFeedTypes->isEmpty())
                            <div class="mt-2 text-sm text-gray-500">Tidak ada tipe pakan dengan stok tersisa.</div>
                        @else
                            <select name="feed_type_id" id="feed_type_id" required class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:ring-primary">
                                <option value="">Pilih tipe pakan...</option>
                                @foreach($availableFeedTypes as $ft)
                                    <option value="{{ $ft->id }}" {{ old('feed_type_id') == $ft->id ? 'selected' : '' }}>
                                        {{ $ft->name }} {{ $ft->brand ? '• ' . $ft->brand : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('feed_type_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Total Quantity (kg)</label>
                        <input type="number" name="total_quantity_kg" step="0.01" min="0.01" value="{{ old('total_quantity_kg', '') }}"
                               class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:ring-primary" required />
                        @error('total_quantity_kg') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <input type="hidden" name="user_id" value="{{ auth()->id() }}" />

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Catatan (opsional)</label>
                        <textarea name="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:ring-primary">{{ old('notes') }}</textarea>
                        @error('notes') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- optional: latitude/longitude fields (hidden or visible as needed) --}}
                    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">

                    <div class="flex items-center justify-end gap-3 pt-4">
                        <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md shadow-sm">Simpan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>