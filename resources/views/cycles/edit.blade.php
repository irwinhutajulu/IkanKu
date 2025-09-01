<x-app-layout>
    <style>[x-cloak]{display:none!important}</style>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Edit Siklus Budidaya') }}
            </h2>

            <a href="{{ route('cycles.index') }}" class="inline-flex items-center gap-2 px-3 py-2 bg-gray-100 dark:bg-gray-800 text-sm rounded">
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

                @php
                    $detailsJson = $cycle->details->map(function($d){
                        return [
                            'fish_name' => $d->fish_name,
                            'base_size_cm' => $d->base_size_cm,
                            'seed_price_per_pcs' => $d->seed_price_per_pcs,
                            'quantity' => $d->quantity,
                        ];
                    })->values()->all();

                    if (empty($detailsJson)) {
                        $detailsJson = [['fish_name'=>'','base_size_cm'=>'','seed_price_per_pcs'=>'','quantity'=>'']];
                    }
                @endphp

                {{-- Alpine-managed form to edit multiple details --}}
                <form action="{{ route('cycles.update', $cycle) }}" method="POST"
                      x-data='{
                        details: @json($detailsJson)
                      }'
                      class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Kolam</label>
                        <select name="pond_id" required class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:ring-primary">
                            <option value="">Pilih kolam...</option>
                            @foreach($ponds as $pond)
                                <option value="{{ $pond->id }}" {{ (string) old('pond_id', $cycle->pond_id) === (string) $pond->id ? 'selected' : '' }}>
                                    {{ $pond->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('pond_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Tanggal Mulai</label>
                            <input type="date" name="start_date" value="{{ old('start_date', optional($cycle->start_date)->format('Y-m-d')) }}" required class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:ring-primary" />
                            @error('start_date') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Tanggal Selesai (opsional)</label>
                            <input type="date" name="end_date" value="{{ old('end_date', optional($cycle->end_date)->format('Y-m-d')) }}" class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:ring-primary" />
                            @error('end_date') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- hidden status input (kept in form, change only if needed) --}}
                    <input type="hidden" name="status" value="{{ old('status', $cycle->status ?? 'aktif') }}" />

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Catatan (opsional)</label>
                        <textarea name="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:ring-primary">{{ old('notes', $cycle->notes) }}</textarea>
                        @error('notes') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- details section (partial uses Alpine "details" from parent) --}}
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-sm font-medium text-gray-700 dark:text-gray-200">Detail Bibit</h3>
                            <button type="button" @click.prevent="details.push({ fish_name:'', base_size_cm:'', seed_price_per_pcs:'', quantity:'' })" class="text-sm px-2 py-1 bg-primary text-white rounded">Tambah Baris</button>
                        </div>

                        <template x-for="(d, i) in details" :key="i">
                            <div class="grid grid-cols-12 gap-2 items-end mb-2">
                                <div class="col-span-4">
                                    <label class="text-xs text-gray-600 dark:text-gray-300">Nama Ikan</label>
                                    <input x-model="d.fish_name" :name="'details['+i+'][fish_name]'" type="text" class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200" />
                                </div>

                                <div class="col-span-2">
                                    <label class="text-xs text-gray-600 dark:text-gray-300">Size (cm)</label>
                                    <input x-model="d.base_size_cm" :name="'details['+i+'][base_size_cm]'" type="text" class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 text-sm" />
                                </div>

                                <div class="col-span-3">
                                    <label class="text-xs text-gray-600 dark:text-gray-300">Harga / pcs</label>
                                    <input x-model="d.seed_price_per_pcs" :name="'details['+i+'][seed_price_per_pcs]'" type="number" min="0" step="0.01" class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 text-sm" />
                                </div>

                                <div class="col-span-2">
                                    <label class="text-xs text-gray-600 dark:text-gray-300">Jumlah</label>
                                    <input x-model="d.quantity" :name="'details['+i+'][quantity]'" type="number" min="1" class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 text-sm" />
                                </div>

                                <div class="col-span-1">
                                    <button type="button" @click.prevent="if(details.length>1) details.splice(i,1)" class="text-sm px-2 py-1 bg-red-600 text-white rounded">x</button>
                                </div>
                            </div>
                        </template>

                        @error('details') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        @error('details.*.fish_name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4">
                        <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md shadow-sm">Simpan Perubahan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>