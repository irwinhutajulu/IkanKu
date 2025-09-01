<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <style>
        /* ensure terminal container doesn't break layout on small screens */
        .ssh-terminal { overflow-x: auto; -webkit-overflow-scrolling: touch; }

        /* allow flex children to shrink properly (prevents overflow) */
        .ssh-line { min-width: 0; }
        .ssh-datetime, .ssh-pond-bracket, .ssh-leader, .ssh-qty { min-width: 0; }

        /* realtime green blinking dot */
        .realtime-dot {
            width: 10px;
            height: 10px;
            border-radius: 9999px;
            background: #10b981; /* emerald-500 */
            box-shadow: 0 0 8px rgba(16,185,129,0.6);
            display: inline-block;
            vertical-align: middle;
            margin-right: 8px;
            animation: realtime-blink 1.2s infinite;
        }
        @keyframes realtime-blink {
            0% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.25; transform: scale(0.9); }
            100% { opacity: 1; transform: scale(1); }
        }

        /* SSH-like terminal style for feeding log */
        .ssh-terminal {
            background: linear-gradient(180deg,#000a0f 0%, #02101a 100%);
            color: #9ae6b4;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, "Roboto Mono", "Courier New", monospace;
            padding: 14px;
            border-radius: 12px;
            box-shadow: 0 6px 30px rgba(2,6,23,0.6);
            border: 1px solid rgba(58, 178, 131, 0.07);
            font-size: 13px;
            line-height: 1.4;
        }
        .ssh-line { display: flex; gap: 12px; align-items: center; white-space: nowrap; }

        /* date + time: date normal, time bold */
        .ssh-datetime { display:flex; gap:6px; align-items:center; flex:0 0 auto; }
        .ssh-datetime .ssh-date { color: #94a3b8; font-weight: 400; font-variant-numeric: tabular-nums; }
        .ssh-datetime .ssh-time { color: #ffffff; font-weight: 700; font-variant-numeric: tabular-nums; margin-left:4px; }

        .ssh-pond-bracket { color: #c7f9fb; flex: 0 0 auto; margin-left:4px; }
        /* leader dotted line filling space between pond and qty */
        .ssh-leader {
            flex: 1 1 auto;
            margin: 0 10px;
            border-bottom: 1px dotted rgba(255,255,255,0.08);
            height: 1px;
            align-self: stretch;
        }
        .ssh-qty { color: #fde68a; flex: 0 0 90px; text-align: right; font-variant-numeric: tabular-nums; }
        .ssh-cursor {
            display: inline-block;
            width: 8px;
            height: 14px;
            margin-left: 6px;
            background: #9ae6b4;
            border-radius: 2px;
            animation: ssh-caret 1s steps(1) infinite;
            vertical-align: bottom;
        }
        @keyframes ssh-caret {
            0% { opacity: 1; transform: translateY(0); }
            50% { opacity: 0; transform: translateY(-2px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* small responsive tweaks */
        @media (max-width: 640px) {
            /* compact sizes on mobile */
            .ssh-datetime { font-size: 12px; gap:6px; }
            .ssh-datetime .ssh-date { display:block; color:#94a3b8; }
            .ssh-datetime .ssh-time { font-weight:700; color:#ffffff; }
            .ssh-pond-bracket { font-size:12px; flex:0 0 100px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
            .ssh-feed { display: none; }
            /* make qty fixed but allow it to shrink on very small screens; keep right aligned */
            .ssh-qty { flex: 0 0 64px; min-width: 56px; font-size:12px; text-align:right; margin-left:8px; }
        }
    </style>

    @php
        // 7 hari terakhir (label yyyy-mm-dd)
        $days = collect(range(6, 0))->map(fn($i) => \Carbon\Carbon::today()->subDays($i)->format('Y-m-d'))->toArray();

        // ambil total pakan per hari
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

        // quick totals for display
        $sum7 = array_sum($dailyTotals);
        $avg = $sum7 ? round($sum7 / max(1, count($dailyTotals)), 2) : 0;

        // --- use FeedingLog model & relations to get last 10 feeding logs (avoid raw joins)
        try {
            if (class_exists(\App\Models\FeedingLog::class)) {
                $rawLogs = \App\Models\FeedingLog::with([
                        'stockConsumptions.feedStock.feedType',
                        'cycle.pond',
                        'user'
                    ])
                    ->orderBy('created_at', 'desc')
                    ->limit(10)
                    ->get();
            } else {
                $rawLogs = collect();
            }
        } catch (\Throwable $e) {
            // fallback to empty collection on error
            $rawLogs = collect();
        }

        // prepare feedLogs for the view (oldest first)
        $feedLogs = ($rawLogs instanceof \Illuminate\Support\Collection) ? $rawLogs->reverse()->values() : collect();

    @endphp

    <!-- make default text light so dark text on dark background becomes visible -->
    <div class="py-12 text-white">
         <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
             <!-- futuristic header card -->
             <div class="mb-6 rounded-2xl overflow-hidden bg-gradient-to-r from-cyan-900 via-indigo-900 to-slate-900 shadow-2xl border border-cyan-700/30">
                 <div class="p-6 flex items-center justify-between gap-6">
                     <div class="flex items-center gap-4">
                         <div>
                            <div class="text-sm text-cyan-100 uppercase tracking-wider">Penggunaan Pakan</div>
                            <div class="text-2xl font-semibold text-white tracking-tight">{{ number_format($sum7, 2) }} kg</div>
                            <div class="text-xs text-cyan-100/70 mt-1">Rata-rata {{ $avg }} kg / hari — 7 hari terakhir</div>
                         </div>
                     </div>

                     <div class="flex items-center gap-4">
                         <div class="px-3 py-2 rounded-md bg-white/6 border border-white/8 text-xs text-white/90 flex flex-col items-center">
                            <div class="flex items-center">
                                <span class="realtime-dot" aria-hidden="true"></span>
                                <span class="uppercase tracking-wide ml-1" style="font-size:11px">Realtime</span>
                            </div>
                            <div class="text-xs text-cyan-100/60 mt-2 text-center">
                                <div class="text-sm font-medium text-white">{{ \Carbon\Carbon::parse($days[0])->format('d M') }} — {{ \Carbon\Carbon::parse(end($days))->format('d M') }}</div>
                            </div>
                         </div>
                     </div>
                 </div>
             </div>

             <!-- chart card (glass / neon) -->
             @include('dashboard._grafikpakan', compact('labels','dailyTotals','sum7'))

             <!-- SSH-like feeding log (10 entries) -->
             <div class="rounded-2xl p-4 bg-gradient-to-b from-black/60 to-slate-900/60 border border-white/6 shadow-lg">
                 <div class="flex items-center justify-between mb-3">
                     <div class="text-sm font-medium text-white">Feeding Logs </div>
                 </div>

                 <div class="ssh-terminal">
                     @if($feedLogs->isEmpty())
                         <div class="text-sm text-gray-400">No recent feeding entries.</div>
                     @else
                        @foreach($feedLogs as $log)
                            @php
                                // pond name via relation
                                $pondName = optional($log->cycle)->pond ? optional($log->cycle->pond)->name : '- pond -';
                                $qty = $log->total_quantity_kg ?? ($log->computed_total_quantity_kg ?? ($log->relationLoaded('stockConsumptions') ? $log->stockConsumptions->sum('quantity_consumed_kg') : 0));
                            @endphp

                            <div class="ssh-line">
                                <div class="ssh-datetime">
                                    <span class="ssh-date">{{ optional($log->created_at)->format('Y-m-d') }}</span>
                                    <span class="ssh-time">{{ optional($log->created_at)->format('H:i') }}</span>
                                </div>

                                <div class="ssh-pond-bracket text-cyan-100 ml-2">
                                    \{{ $pondName }}
                                </div>

                                <div class="ssh-leader" aria-hidden="true"></div>

                                <div class="ssh-qty">{{ number_format((float)$qty, 2) }} kg</div>
                            </div>
                         @endforeach
                     @endif

                     {{-- blinking cursor at bottom right like ssh prompt --}}
                     <div style="margin-top:10px; display:flex; justify-content:flex-start; align-items:center;">
                         <span style="color:#94a3b8; margin-right:8px">root@ikan:~$</span>
                         <span class="ssh-cursor" aria-hidden="true"></span>
                     </div>
                 </div>
             </div>
         </div>
     </div>
</x-app-layout>
