<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Stok Pakan</h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-4">

                @if(empty($groupedStocks) || $groupedStocks->isEmpty())
                    <div class="py-12 text-center text-gray-500">Belum ada data stok.</div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($groupedStocks as $feedTypeName => $items)
                            @include('feed_stock._card', ['feedTypeName' => $feedTypeName, 'items' => $items])
                        @endforeach
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>