<div
        x-cloak
        x-show="showEdit"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4"
        @keydown.escape.window="showEdit = false"
    >
        <div x-show="showEdit" x-transition class="w-full max-w-lg bg-white dark:bg-gray-900 rounded-xl shadow-lg overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 dark:border-gray-800">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100" x-text="mode === 'edit' ? 'Edit Pakan' : 'Tambah Pakan'"></h3>
                <button type="button" @click="showEdit = false" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form :action="mode === 'edit' ? '/feed-types/' + selected.id : '/feed-types'" method="POST" class="px-6 py-6">
                @csrf
                <template x-if="mode === 'edit'">
                    <input type="hidden" name="_method" value="PUT" />
                </template>

                <div class="grid gap-4">
                    <div>
                        <label for="edit-name" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Nama</label>
                        <input id="edit-name" x-model="selected.name" name="name" type="text" required
                            class="mt-1 block w-full rounded-md border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Brand</label>
                        <input x-model="selected.brand" name="brand" type="text"
                            class="mt-1 block w-full rounded-md border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Berat per Karung (kg)</label>
                        <input x-model="selected.weight_per_bag_kg" name="weight_per_bag_kg" type="number" step="0.01" min="0" required
                            class="mt-1 block w-full rounded-md border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary" />
                    </div>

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