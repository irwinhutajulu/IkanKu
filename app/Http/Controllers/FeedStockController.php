<?php

namespace App\Http\Controllers;

use App\Models\FeedStock;
use App\Models\FeedPurchaseDetail;
use App\Models\FeedType;
use Illuminate\Http\Request;

class FeedStockController extends Controller
{
    public function index()
    {
        // eager load feedType dan purchaseDetail.purchase supaya partial tidak melakukan query tambahan
        $stocks = \App\Models\FeedStock::with(['feedType', 'purchaseDetail.purchase'])->get();

        $groupedStocks = $stocks->groupBy(function ($s) {
            return optional($s->feedType)->name ?? 'Unknown';
        })->sortKeys();

        return view('feed_stock.index', compact('groupedStocks'));
    }

    public function create()
    {
        $feedTypes = FeedType::orderBy('name')->get();
        $purchaseDetails = FeedPurchaseDetail::with('feedType')->orderBy('id', 'desc')->get();
        return view('feed_stock.create', compact('feedTypes', 'purchaseDetails'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'purchase_detail_id'   => ['required','exists:feed_purchase_details,id'],
            'feed_type_id'         => ['required','exists:feed_types,id'],
            'initial_quantity_kg'  => ['required','numeric','min:0'],
            'current_quantity_kg'  => ['required','numeric','min:0'],
            'entry_date'           => ['required','date'],
        ]);

        FeedStock::create($data);

        return redirect()->route('feed-stocks.index')->with('success', 'Feed stock created.');
    }

    public function show(FeedStock $feedStock)
    {
        $feedStock->load(['feedType','purchaseDetail']);
        return view('feed_stock.show', compact('feedStock'));
    }

    public function edit(FeedStock $feedStock)
    {
        $feedTypes = FeedType::orderBy('name')->get();
        $purchaseDetails = FeedPurchaseDetail::with('feedType')->orderBy('id', 'desc')->get();
        return view('feed_stock.edit', compact('feedStock', 'feedTypes', 'purchaseDetails'));
    }

    public function update(Request $request, FeedStock $feedStock)
    {
        $data = $request->validate([
            'purchase_detail_id'   => ['required','exists:feed_purchase_details,id'],
            'feed_type_id'         => ['required','exists:feed_types,id'],
            'initial_quantity_kg'  => ['required','numeric','min:0'],
            'current_quantity_kg'  => ['required','numeric','min:0'],
            'entry_date'           => ['required','date'],
        ]);

        $feedStock->update($data);

        return redirect()->route('feed-stocks.index')->with('success', 'Feed stock updated.');
    }

    public function destroy(FeedStock $feedStock)
    {
        $feedStock->delete();
        return redirect()->route('feed-stocks.index')->with('success', 'Feed stock deleted.');
    }
}