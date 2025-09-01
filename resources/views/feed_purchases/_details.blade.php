<div>
    <div class="flex items-center justify-between mb-2">
        <h3 class="text-sm font-medium text-gray-700 dark:text-gray-200">Detail Pembelian</h3>
        <button type="button" @click.prevent="add()" class="text-sm px-2 py-1 bg-primary text-white rounded">Tambah Baris</button>
    </div>

    <template x-for="(d, i) in details" :key="i">
        <div class="border rounded p-3 mb-3">
            <!-- jenis pakan -->
            <div class="mb-2">
                <div class="flex items-center justify-end">
                    <button type="button"  @click.prevent="remove(i)" class="text-sm px-3 py-1 bg-red-600 text-white rounded">x</button>
                </div>

            <select x-model="d.feed_type_id" :name="'details['+i+'][feed_type_id]'" class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200">
                    <option value="">Pilih jenis pakan...</option>
                    @foreach($feedTypes as $ft)
                        <option value="{{ $ft->id }}" x-bind:selected="d.feed_type_id == '{{ $ft->id }}'">{{ $ft->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- jumlah & harga (side by side on sm+) -->
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-end">
                <div class="col-span-12 sm:col-span-5">
                    <label class="text-xs text-gray-600 dark:text-gray-300">Jumlah (karung)</label>
                    <input x-model.number="d.quantity_bags" :name="'details['+i+'][quantity_bags]'" type="number" min="0" step="1" inputmode="numeric"
                           class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 text-sm" />
                </div>

                <div class="col-span-12 sm:col-span-5">
                    <label class="text-xs text-gray-600 dark:text-gray-300">Harga / karung</label>
                    <input x-model.number="d.price_per_bag" :name="'details['+i+'][price_per_bag]'" type="number" min="0" step="1" inputmode="numeric"
                           class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 text-sm" />
                </div>

                <!-- remove button moved to Harga Total row -->
             </div>

            <!-- harga total + remove button on the right -->
            <div class="mt-3 flex items-center justify-between text-sm text-gray-700 dark:text-gray-200">
                <div>
                    <span class="font-medium">Harga Total :</span>
                    <span class="ml-2 text-sm text-gray-800 dark:text-gray-100"
                          x-text="new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(((+d.quantity_bags)||0) * ((+d.price_per_bag)||0))">
                    </span>
                </div>

            </div>
        </div>
    </template>

    @error('details') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    @error('details.*.feed_type_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    @error('details.*.quantity_bags') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    @error('details.*.price_per_bag') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
</div>