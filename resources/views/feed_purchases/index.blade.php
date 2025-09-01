<x-app-layout>
    <style>[x-cloak]{display:none!important}</style>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Pembelian Pakan') }}
            </h2>

            <div class="flex items-center space-x-3">
                <form method="GET" action="{{ route('feed-purchases.index') }}" class="hidden sm:flex items-center">
                    <input name="q" type="search" placeholder="Cari supplier / catatan..."
                        value="{{ request('q') }}"
                        class="px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-primary" />
                </form>

                <a href="{{ route('feed-purchases.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-md shadow-sm transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Pembelian
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-4">
                @forelse($purchases as $purchase)
                    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <div class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                                    {{ optional($purchase->purchase_date)->format('Y-m-d') ?? '-' }}
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                    {{ $purchase->supplier ?? '—' }}
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="text-right">
                                    <div class="inline-flex items-center px-2 py-1 rounded-full bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-100 text-xs font-medium">
                                        Rp {{ number_format($purchase->total_cost ?? 0, 0, ',', '.') }}
                                    </div>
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
                                            <a href="{{ route('feed-purchases.edit', $purchase) }}" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700">
                                                {{ __('Edit') }}
                                            </a>

                                            <form method="POST" action="{{ route('feed-purchases.destroy', $purchase) }}" onsubmit="return confirm('Yakin ingin menghapus pembelian ini?')">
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

                        <div class="mt-3 text-sm text-gray-600 dark:text-gray-300">
                            <span class="font-medium">Catatan:</span>
                            <span class="ml-1">{{ $purchase->notes ?? '-' }}</span>
                        </div>

                        @if($purchase->details && $purchase->details->count())
                            <div class="mt-3 border-t border-gray-100 dark:border-gray-700 pt-3 space-y-2 text-sm text-gray-700 dark:text-gray-200">
                                @foreach($purchase->details as $detail)
                                    <div class="flex items-center justify-between">
                                        <div class="text-sm">
                                            {{ optional($detail->feedType)->name ?? '—' }}
                                            @if($detail->quantity_bags)
                                                <span class="text-xs text-gray-500 ml-2">({{ $detail->quantity_bags }} karung)</span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $detail->quantity_bags ?? 0 }} × Rp {{ number_format($detail->price_per_bag ?? 0, 0, ',', '.') }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="mt-3 text-sm text-gray-500 dark:text-gray-400">Tidak ada detail.</div>
                        @endif
                    </div>
                @empty
                    <div class="py-8 text-center text-gray-500 dark:text-gray-400">
                        Belum ada data pembelian pakan.
                    </div>
                @endforelse

                <div class="mt-4">
                    {{ $purchases->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>