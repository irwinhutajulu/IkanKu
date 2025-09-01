<div>
    <div class="flex items-center justify-between mb-2">
        <h3 class="text-sm font-medium text-gray-700 dark:text-gray-200">Detail Bibit</h3>
        <button type="button" @click.prevent="add()" class="text-sm px-2 py-1 bg-primary text-white rounded">Tambah Baris</button>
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
                <button type="button" @click.prevent="remove(i)" class="text-sm px-2 py-1 bg-red-600 text-white rounded">x</button>
            </div>
        </div>
    </template>

    @error('details') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    @error('details.*.fish_name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
</div>