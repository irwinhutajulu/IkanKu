<x-app-layout>
    <style>[x-cloak]{display:none!important}</style>

    @php
        $salesDefault = old('sales', [['buyer_name'=>'','species'=>'','fish_grade'=>'Daging','weight_kg'=>'','price_per_kg'=>'']]);
    @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Tambah Data Panen') }}
            </h2>

            <a href="{{ route('harvest-events.index') }}" class="inline-flex items-center gap-2 px-3 py-2 bg-gray-100 dark:bg-gray-800 text-sm rounded">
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

                <form action="{{ route('harvest-events.store') }}" method="POST"
                      x-data="{
                        sales: {{ json_encode($salesDefault) }},
                        cycleId: '{{ old('cycle_id','') }}',
                        speciesList: [],
                        buyersList: {{ json_encode($buyers ?? []) }},
                        add(){ this.sales.push({buyer_name:'', species:'', fish_grade:'Daging', weight_kg:'', price_per_kg:''}) },
                        remove(i){ if(this.sales.length>1) this.sales.splice(i,1) },
                        async loadSpecies(){
                            if(!this.cycleId){ this.speciesList = []; return; }
                            try{
                                const res = await fetch('/cycles/'+this.cycleId+'/species');
                                if(res.ok){ this.speciesList = await res.json(); }
                                else { this.speciesList = []; }
                            }catch(e){
                                this.speciesList = [];
                            }
                        }
                      }"
                      x-init="loadSpecies(); $watch('cycleId', () => loadSpecies())"
                      class="space-y-4">
                    @csrf

                    {{-- datalist suggestions untuk pembeli (global, digunakan oleh setiap card) --}}
                    <datalist id="buyers-list">
                        @foreach(($buyers ?? []) as $b)
                            <option value="{{ $b }}"></option>
                        @endforeach
                    </datalist>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Siklus</label>
                        <select name="cycle_id" x-model="cycleId" required class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:ring-primary">
                            <option value="">Pilih siklus...</option>
                            @foreach($cycles as $c)
                                <option value="{{ $c->id }}" {{ old('cycle_id') == $c->id ? 'selected' : '' }}>
                                    {{ optional($c->pond)->name ?? "Cycle #{$c->id}" }} — {{ $c->start_date->format('d/m/Y') }}
                                </option>
                            @endforeach
                        </select>
                        @error('cycle_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Tanggal Panen</label>
                            <input type="date" name="event_date" value="{{ old('event_date', now()->toDateString()) }}" required class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:ring-primary" />
                            @error('event_date') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Selesai Panen</label>
                            <select name="selesai_panen" class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-200">
                                <option value="no" {{ old('selesai_panen','no') === 'no' ? 'selected' : '' }}>No</option>
                                <option value="yes" {{ old('selesai_panen') === 'yes' ? 'selected' : '' }}>Yes</option>
                            </select>
                            @error('selesai_panen') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Catatan (opsional)</label>
                        <textarea name="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:ring-primary">{{ old('notes') }}</textarea>
                    </div>

                    <hr class="my-3">

                    {{-- Sales cards managed by Alpine --}}
                    <div>
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-medium text-gray-800 dark:text-gray-200">Penjualan (per pembeli / ukuran)</h3>
                        </div>

                        <div class="mt-3 flex justify-end">
                            <button type="button" @click="add()" class="px-3 py-2 bg-primary dark:bg-primary rounded text-sm">Tambah Penjualan</button>
                        </div>

                        <div class="mt-4 space-y-4">
                            <template x-for="(row, index) in sales" :key="index">
                                @include('harvest_events._card')
                            </template>
                        </div>

                        @error('sales') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                    <div class="flex items-center justify-end gap-3 pt-4">
                        <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md shadow-sm">Simpan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>