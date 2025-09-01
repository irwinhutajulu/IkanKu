@php
    // 7 hari terakhir (label yyyy-mm-dd)
    $days = collect(range(6, 0))->map(fn($i) => \Carbon\Carbon::today()->subDays($i)->format('Y-m-d'))->toArray();

    // ambil total pakan per hari (pastikan nama tabel/kolom sesuai)
    $from = \Carbon\Carbon::today()->subDays(6)->startOfDay();
    $rows = \Illuminate\Support\Facades\DB::table('stock_consumption_log')
        ->select(\Illuminate\Support\Facades\DB::raw("date(created_at) as day"), \Illuminate\Support\Facades\DB::raw("sum(quantity_consumed_kg) as total"))
        ->where('created_at', '>=', $from)
        ->groupBy('day')
        ->pluck('total', 'day')
        ->toArray();

    // friendly labels + daily totals (non-kumulatif)
    $labels = array_map(fn($d) => \Carbon\Carbon::parse($d)->format('d M'), $days);
    $dailyTotals = array_map(fn($d) => isset($rows[$d]) ? (float) $rows[$d] : 0.0, $days);

    $sum7 = array_sum($dailyTotals);
@endphp

<div class="rounded-2xl p-6 bg-white/5 backdrop-blur-md border border-white/6 shadow-lg mb-6">
    <div class="flex items-center justify-between mb-4">
       <h3 class="text-sm font-medium text-white">Penggunaan Pakan - 7 Hari</h3>
       <div class="text-xs text-cyan-100/60">Satuan: kg / hari</div>
    </div>

    <div class="w-full" style="height:300px;">
        <canvas id="feedUsageChart" class="w-full h-full rounded-lg"></canvas>
    </div>
</div>

{{-- Chart.js + render chart --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    (function(){
        const labels = {!! json_encode($labels) !!};
        const data = {!! json_encode($dailyTotals) !!};

        const canvas = document.getElementById('feedUsageChart');
        const ctx = canvas.getContext('2d');

        // gradient stroke & fill
        const strokeGrad = ctx.createLinearGradient(0, 0, canvas.width, 0);
        strokeGrad.addColorStop(0, '#06b6d4');
        strokeGrad.addColorStop(1, '#7c3aed');

        const fillGrad = ctx.createLinearGradient(0, 0, 0, canvas.height);
        fillGrad.addColorStop(0, 'rgba(6,182,212,0.12)');
        fillGrad.addColorStop(1, 'rgba(124,58,237,0.02)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pakan (kg) / hari',
                    data: data,
                    borderColor: strokeGrad,
                    backgroundColor: fillGrad,
                    pointBackgroundColor: '#06b6d4',
                    pointBorderColor: '#0ea5a4',
                    pointRadius: 5,
                    tension: 0.35,
                    borderWidth: 3,
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#c7f9fb' },
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255,255,255,0.04)' },
                        ticks: { color: '#c7f9fb' },
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#ffffff',
                        bodyColor: '#cdebf3',
                        padding: 10,
                        cornerRadius: 6,
                    }
                }
            }
        });
    })();
</script>