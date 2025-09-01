<x-app-layout>
    <style>[x-cloak]{display:none!important}</style>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Tambah Siklus Budidaya') }}
            </h2>

            <a href="{{ route('cycles.index') }}" class="inline-flex items-center gap-0 px-3 py-2 bg-gray-100 dark:bg-gray-800 text-sm rounded">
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

                {{-- Alpine-managed form to add multiple details --}}
                <form action="{{ route('cycles.store') }}" method="POST" x-data="{
                        details: [{ fish_name:'', base_size_cm:'', seed_price_per_pcs:'', quantity:'' }],
                        add(){ this.details.push({ fish_name:'', base_size_cm:'', seed_price_per_pcs:'', quantity:'' }) },
                        remove(i){ if(this.details.length>1) this.details.splice(i,1) }
                    }" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Kolam</label>
                        <select name="pond_id" required class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:ring-primary">
                            <option value="">Pilih kolam kosong...</option>
                            @foreach($ponds as $pond)
                                <option value="{{ $pond->id }}" {{ old('pond_id') == $pond->id ? 'selected' : '' }}>
                                    {{ $pond->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('pond_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Tanggal Mulai</label>
                            <input type="date" name="start_date" value="{{ old('start_date') }}" required class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:ring-primary" />
                            @error('start_date') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- hidden status input with default value --}}
                    <input type="hidden" name="status" value="{{ old('status','aktif') }}" />

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Catatan (opsional)</label>
                        <textarea name="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:ring-primary">{{ old('notes') }}</textarea>
                        @error('notes') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- include details partial --}}
                    @include('cycles._details')

                    <div class="flex items-center justify-end gap-3 pt-4">
                        <a href="{{ route('cycles.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-sm rounded-md">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md shadow-sm">Simpan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>