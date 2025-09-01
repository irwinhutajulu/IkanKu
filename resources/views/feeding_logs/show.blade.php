<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Detail Feeding Log</h2>
            <div class="inline-flex items-center gap-2">
                <a href="{{ route('feeding-logs.index') }}" class="inline-flex items-center gap-2 px-3 py-2 bg-gray-100 dark:bg-gray-800 text-sm rounded">Kembali</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 space-y-4">
                <div>
                    <div class="text-sm text-gray-500">ID</div>
                    <div class="font-medium text-lg text-gray-800 dark:text-gray-200">{{ $feedingLog->id }}</div>
                </div>

                <div>
                    <div class="text-sm text-gray-500">Cultivation Cycle</div>
                    <div class="font-medium">{{ optional($feedingLog->cycle)->name ?? ('#'.$feedingLog->cycle_id) }}</div>
                </div>

                <div>
                    <div class="text-sm text-gray-500">Petugas</div>
                    <div class="font-medium">{{ optional($feedingLog->user)->name ?? ('#'.$feedingLog->user_id) }}</div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="text-sm text-gray-500">Waktu Log</div>
                        <div class="font-medium">{{ optional($feedingLog->log_time)->format('Y-m-d H:i') ?? '-' }}</div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500">Total Quantity (kg)</div>
                        <div class="font-medium">{{ isset($feedingLog->total_quantity_kg) ? number_format($feedingLog->total_quantity_kg, 2, ',', '.') . ' kg' : '-' }}</div>
                    </div>
                </div>

                <div>
                    <div class="text-sm text-gray-500">Catatan</div>
                    <div class="font-medium whitespace-pre-wrap">{{ $feedingLog->notes ?? '-' }}</div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="text-sm text-gray-500">Latitude</div>
                        <div class="font-medium">{{ $feedingLog->latitude ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Longitude</div>
                        <div class="font-medium">{{ $feedingLog->longitude ?? '-' }}</div>
                    </div>
                </div>

                @if($feedingLog->latitude && $feedingLog->longitude)
                    <div>
                        <a target="_blank" rel="noopener" href="https://www.google.com/maps?q={{ $feedingLog->latitude }},{{ $feedingLog->longitude }}" class="text-sm text-primary">Lihat di Maps</a>
                    </div>
                @endif

                <div class="flex items-center justify-end gap-3 pt-4">
                    <a href="{{ route('feeding-logs.edit', $feedingLog) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md">Edit</a>

                    <form action="{{ route('feeding-logs.destroy', $feedingLog) }}" method="POST" onsubmit="return confirm('Hapus feeding log ini?')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-