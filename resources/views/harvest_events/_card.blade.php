<div class="border rounded p-3 mb-3">
    <div class="flex items-center justify-between mb-2">
        <h3 class="text-sm font-medium text-gray-700 dark:text-gray-200">Detail Penjualan</h3>
        <button type="button" @click.prevent="remove(index)" class="text-sm px-3 py-1 bg-red-600 text-white rounded">x</button>
    </div>

    <!-- baris input: buyer + species -->
    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-end">
        <div class="col-span-12 sm:col-span-5">
            <label class="text-xs text-gray-600 dark:text-gray-300">Nama Pembeli</label>
            <input type="text" x-model="row.buyer_name" :name="'sales['+index+'][buyer_name]'" class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 text-sm p-2 bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-200" placeholder="Nama pembeli..." />
        </div>

        <div class="col-span-12 sm:col-span-4">
            <label class="text-xs text-gray-600 dark:text-gray-300">Species</label>
            <select x-model="row.species" :name="'sales['+index+'][species]'" class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 text-sm p-2 bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-200">
                <option value="">Pilih species...</option>
                <template x-for="sp in speciesList" :key="sp">
                    <option :value="sp" x-text="sp"></option>
                </template>
            </select>
        </div>

        <div class="col-span-12 sm:col-span-3">
            <label class="text-xs text-gray-600 dark:text-gray-300">Ukuran</label>
            <select x-model="row.fish_grade" :name="'sales['+index+'][fish_grade]'" class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 text-sm p-2 bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-200">
                <option value="Daging">Daging</option>
                <option value="Galon">Galon</option>
                <option value="Bibit">Bibit</option>
            </select>
        </div>
    </div>

    <!-- baris jumlah & harga -->
    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-end mt-3">
        <div class="col-span-12 sm:col-span-5">
            <label class="text-xs text-gray-600 dark:text-gray-300">Berat (kg)</label>
            <input type="number" x-model="row.weight_kg" :name="'sales['+index+'][weight_kg]'" class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 text-sm p-2 bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-200" placeholder="0.00" />
        </div>

        <div class="col-span-12 sm:col-span-5">
            <label class="text-xs text-gray-600 dark:text-gray-300">Harga / kg (Rp)</label>
            <input type="number" x-model="row.price_per_kg" :name="'sales['+index+'][price_per_kg]'" class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 text-sm p-2 bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-200" placeholder="0" />
        </div>

        <div class="col-span-12 sm:col-span-2 flex items-center">
            <div class="w-full">
                <label class="text-xs text-gray-600 dark:text-gray-300">Subtotal</label>
                <div class="mt-1 text-sm text-gray-800 dark:text-gray-100 font-medium"
                     x-text="new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(((+row.weight_kg)||0) * ((+row.price_per_kg)||0))">
                </div>
            </div>
        </div>
    </div>

    @error('sales') <p class="text-xs text-red-600 mt-2">{{ $message }}</p> @enderror
    @error('sales.*.buyer_name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    @error('sales.*.weight_kg') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    @error('sales.*.price_per_kg') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
</div>