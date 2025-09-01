<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\FeedingLog;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // safe defaults
        $labels = [];
        $dailyTotals = [];
        $sum7 = 0;
        $avg = 0;
        $days = [];
        $feedLogs = collect();

        try {
            // 7 hari terakhir
            $days = collect(range(6, 0))->map(fn($i) => Carbon::today()->subDays($i)->format('Y-m-d'))->toArray();
            $from = Carbon::today()->subDays(6)->startOfDay();

            $rows = DB::table('stock_consumption_log')
                ->select(DB::raw("date(created_at) as day"), DB::raw("sum(quantity_consumed_kg) as total"))
                ->where('created_at', '>=', $from)
                ->groupBy('day')
                ->pluck('total', 'day')
                ->toArray();

            $labels = array_map(fn($d) => Carbon::parse($d)->format('d M'), $days);
            $dailyTotals = array_map(fn($d) => isset($rows[$d]) ? (float) $rows[$d] : 0.0, $days);

            $sum7 = array_sum($dailyTotals);
            $avg = $sum7 ? round($sum7 / max(1, count($dailyTotals)), 2) : 0;

            // last 10 feeding logs (eager-load relations used in views)
            $rawLogs = FeedingLog::with([
                    'stockConsumptions.feedStock.feedType',
                    'cycle.pond',
                    'user'
                ])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            $feedLogs = $rawLogs->reverse()->values();
        } catch (\Throwable $e) {
            // log and continue with defaults
            \Log::error('DashboardController@index error: '.$e->getMessage());
        }

        return view('dashboard', compact('labels', 'dailyTotals', 'sum7', 'avg', 'feedLogs', 'days'));
    }
}