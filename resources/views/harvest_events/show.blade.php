<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Detail Panen</h2>
            <a href="{{ route('harvest-events.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-200 dark:bg-gray-700 text-sm rounded-md">Kembali</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-md sm:rounded-lg p-6">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="text-xs text-gray-500">Siklus</div>
                        <div class="font-medium">{{ optional($harvest->cycle->pond)->name ?? "Cycle #{$harvest->cycle_id}" }}</div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-gray-500">Tanggal</div>
                        <div class="font-medium">{{ $harvest->event_date?->format('Y-m-d') ?? '-' }}</div>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="text-xs text-gray-500">Catatan</div>
                    <div class="mt-1 text-sm text-gray-700 dark:text-gray-300">{{ $harvest->notes ?? '-' }}</div>
                </div>

                <div class="mt-6">
                    <h3 class="text-sm font-medium text-gray-800 dark:text-gray-200">Daftar Penjualan</h3>
                    <div class="mt-3 border rounded">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th class="p-2 text-left">Pembeli</th>
                                    <th class="p-2 text-left">Species</th>
                                    <th class="p-2 text-left">Ukuran</th>
                                    <th class="p-2 text-right">Berat (kg)</th>
                                    <th class="p-2 text-right">Harga/kg</th>
                                    <th class="p-2 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($harvest->sales as $s)
                                    <tr class="border-t">
                                        <td class="p-2">{{ optional($s->buyer)->name ?? ($s->buyer_name ?? '-') }}</td>
                                        <td class="p-2">{{ $s->species ?? '-' }}</td>
                                        <td class="p-2">{{ $s->fish_grade }}</td>
                                        <td class="p-2 text-right">{{ number_format($s->weight_kg,2) }}</td>
                                        <td class="p-2 text-right">Rp {{ number_format($s->price_per_kg,0,',','.') }}</td>
                                        <td class="p-2 text-right">Rp {{ number_format($s->subtotal_revenue,0,',','.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <td colspan="3" class="p-2 text-right font-medium">Total</td>
                                    <td class="p-2 text-right font-medium">{{ number_format($harvest->sales->sum('weight_kg'),2) }} kg</td>
                                    <td></td>
                                    <td class="p-2 text-right font-medium">Rp {{ number_format($harvest->sales->sum('subtotal_revenue'),0,',','.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>