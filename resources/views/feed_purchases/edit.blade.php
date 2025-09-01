<x-app-layout>
    <style>[x-cloak]{display:none!important}</style>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Edit Pembelian') }}
            </h2>

            <a href="{{ route('feed-purchases.index') }}" class="inline-flex items-center gap-2 px-3 py-2 bg-gray-100 dark:bg-gray-800 text-sm rounded">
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
                    // prepare details default for Alpine
                    $detailsDefault = old('details', $purchase->details->map(function($d){
                        return [
                            'feed_type_id' => $d->feed_type_id,
                            'quantity_bags' => $d->quantity_bags,
                            'price_per_bag' => $d->price_per_bag,
                        ];
                    })->toArray() ?: [['feed_type_id' => '', 'quantity_bags' => '', 'price_per_bag' => '']]);

                    // suppliers list (controller may pass $suppliers)
                    $supplierList = collect($suppliers ?? [])->filter()->unique()->values()->all();
                    $oldSupplier = old('supplier', $purchase->supplier ?? '');
                @endphp

                <form action="{{ route('feed-purchases.update', $purchase) }}" method="POST"
                      x-data='{
                        details: {!! json_encode($detailsDefault) !!},
                        add(){ this.details.push({ feed_type_id: "", quantity_bags: "", price_per_bag: "" }) },
                        remove(i){ if(this.details.length > 1) this.details.splice(i,1) }
                      }'
                      class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Tanggal Pembelian</label>
                        <input type="date" name="purchase_date" value="{{ old('purchase_date', $purchase->purchase_date ? $purchase->purchase_date->format('Y-m-d') : now()->format('Y-m-d')) }}" required
                               class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:ring-primary" />
                        @error('purchase_date') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <div x-data='{
                                suppliers: @json($supplierList, JSON_HEX_APOS|JSON_HEX_QUOT),
                                selected: @json($oldSupplier, JSON_HEX_APOS|JSON_HEX_QUOT),
                                showCustom: false,
                                init(){ if(this.selected && ! this.suppliers.includes(this.selected)){ this.showCustom = true } }
                            }'
                            x-init="init()"
                        >
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Supplier</label>

                            <select
                                x-bind:name="showCustom ? '' : 'supplier'"
                                x-model="selected"
                                @change="if($event.target.value === '__new__'){ showCustom = true; selected = ''; $nextTick(()=> $refs.custom && $refs.custom.focus()) } else { showCustom = false }"
                                class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200"
                            >
                                <option value="">Pilih supplier...</option>
                                <template x-for="s in suppliers" :key="s">
                                    <option x-text="s" :value="s" x-bind:selected="selected == s"></option>
                                </template>
                                <option value="__new__">Tambah baru...</option>
                            </select>

                            <input
                                x-show="showCustom"
                                x-ref="custom"
                                x-model="selected"
                                name="supplier"
                                type="text"
                                placeholder="Masukkan nama supplier..."
                                class="mt-2 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200"
                            />

                            @error('supplier') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- total pembelian (auto update dari details) -->
                    <div class="mt-3">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Total Pembelian</label>
                        <div class="mt-1 text-lg font-semibold text-gray-800 dark:text-gray-100"
                             x-text="new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(details.reduce((sum, d) => sum + (((+d.quantity_bags)||0) * (((+d.price_per_bag)||0))), 0))">
                            Rp 0
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Catatan (opsional)</label>
                        <textarea name="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200">{{ old('notes', $purchase->notes) }}</textarea>
                        @error('notes') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    @include('feed_purchases._details', ['feedTypes' => $feedTypes])

                    <div class="flex items-center justify-end gap-3 pt-4">
                        <a href="{{ route('feed-purchases.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-sm rounded-md">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md shadow-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>