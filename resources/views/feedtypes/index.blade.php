<x-app-layout>
    <style>[x-cloak]{display:none!important}</style>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200">
                {{ __('Pakan') }}
            </h2>

            <div class="flex items-center space-x-3">
                <form method="GET" action="{{ route('feed-types.index') }}" class="hidden sm:flex items-center">
                    <input name="q" type="search" placeholder="Cari nama atau brand..."
                        class="px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-primary" />
                </form>

                <button type="button" @click="$dispatch('open-create')"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-md shadow-sm transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Pakan Baru
                </button>
                
            </div>
        </div>
        
    </x-slot>

    <div x-data="{ 
            showEdit: false,
            mode: 'create', /* 'create' | 'edit' */
            selected: { id: null, name: '', brand: '', weight_per_bag_kg: '', description: '' },
            openCreate(){
                this.selected = { id: null, name: '', brand: '', weight_per_bag_kg: '', description: '' };
                this.mode = 'create';
                this.showEdit = true;
                this.$nextTick(()=>{ document.getElementById('edit-name')?.focus(); });
            },
            openEdit(item){
                this.selected = item;
                this.mode = 'edit';
                this.showEdit = true;
                this.$nextTick(()=>{ document.getElementById('edit-name')?.focus(); });
            }
        }" @open-create.window="openCreate()" class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-md sm:rounded-lg p-4 overflow-visible">
                
                <div class="grid gap-3">
                    @forelse($feedTypes as $feedType)
                        <div class="flex items-center justify-between gap-2 p-3 bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-700 rounded-lg shadow-sm hover:shadow-md transition">
                            <div class="flex items-start gap-2">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <div class="text-xl font-semibold text-gray-800 dark:text-gray-100">
                                            {{ $feedType->name ?? '-' }}
                                        </div>
                                        @if($feedType->brand)
                                            <span class="text-xs px-1 py-0.5 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                                                {{ $feedType->brand }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <div class="text-base text-gray-600 dark:text-gray-300">
                                    <span class="font-medium text-gray-800 dark:text-gray-100">{{ $feedType->weight_per_bag_kg ?? '-' }}</span>
                                    <span class="text-xs"> kg</span>
                                </div>

                                <div class="relative">
                                    <x-dropdown align="right" width="48">
                                        <x-slot name="trigger">
                                            <button class="inline-flex items-center p-2 text-gray-500 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 rounded focus:outline-none">
                                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v.01M12 12v.01M12 18v.01" />
                                                </svg>
                                            </button>
                                        </x-slot>

                                        <x-slot name="content">
                                            {{-- Edit opens inline modal instead of navigating --}}
                                            <button type="button" @click="openEdit({!! \Illuminate\Support\Js::from($feedType) !!})" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700">
                                                {{ __('Edit') }}
                                            </button>

                                            <form method="POST" action="{{ route('feed-types.destroy', $feedType) }}" onsubmit="return confirm('Yakin hapus?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                                                    {{ __('Hapus') }}
                                                </button>
                                            </form>
                                        </x-slot>
                                    </x-dropdown>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-gray-500 dark:text-gray-400">
                            Belum ada data.
                        </div>
                    @endforelse
                </div>

                <div class="mt-4">
                    {{ $feedTypes->withQueryString()->links() }}
                </div>
            </div>
        </div>

        <!-- Edit Modal (included partial) -->
        @include('feedtypes._popup')
     </div>
 </x-app-layout>