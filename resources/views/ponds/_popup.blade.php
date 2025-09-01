<div
    x-cloak
    x-show="showEdit"
    x-transition.opacity
    class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 p-4"
    @keydown.escape.window="showEdit = false"
>
    <div x-show="showEdit" x-transition class="w-full max-w-lg bg-white dark:bg-gray-900 rounded-xl shadow-lg overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 dark:border-gray-800">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100" x-text="mode === 'edit' ? 'Edit Kolam' : 'Tambah Kolam'"></h3>
            <button type="button" @click="showEdit = false" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form :action="mode === 'edit' ? '/ponds/' + selected.id : '/ponds'" method="POST" class="px-6 py-6" @submit.prevent="$el.submit()">
            @csrf
            <template x-if="mode === 'edit'">
                <input type="hidden" name="_method" value="PUT" />
            </template>

            <!-- keep status as hidden so it isn't editable but its value is preserved/submitted -->
            <input type="hidden" name="status" x-model="selected.status" />

            <div class="grid gap-4">
                <div>
                    <label for="pond-name" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Nama</label>
                    <input id="pond-name" x-model="selected.name" name="name" type="text" required
                        class="mt-1 block w-full rounded-md border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Lokasi</label>
                    <input x-model="selected.location" name="location" type="text"
                        class="mt-1 block w-full rounded-md border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Luas (m²)</label>
                    <input x-model="selected.area_m2" name="area_m2" type="number" step="0.01" min="0" required
                        class="mt-1 block w-full rounded-md border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary" />
                </div>

                <!-- latitude/longitude hidden: populated automatically on create via fetchLocation() -->
                <input type="hidden" name="latitude" x-model="selected.latitude" />
                <input type="hidden" name="longitude" x-model="selected.longitude" />

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="showEdit = false" class="px-4 py-2 rounded-md border border-gray-200 dark:border-gray-700 text-sm text-gray-700 dark:text-gray-200">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-md bg-primary text-white text-sm">
                        Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>