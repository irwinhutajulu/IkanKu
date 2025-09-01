<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\FeedType;
use App\Models\FeedPurchaseDetail;

class FeedStock extends Model
{
    use HasFactory;

    // migration used table name 'feed_stock'
    protected $table = 'feed_stock';

    protected $fillable = [
        'purchase_detail_id',
        'feed_type_id',
        'initial_quantity_kg',
        'current_quantity_kg',
        'entry_date',
    ];

    protected $casts = [
        'initial_quantity_kg' => 'float',
        'current_quantity_kg' => 'float',
        'entry_date' => 'date',
    ];

    public function purchaseDetail()
    {
        return $this->belongsTo(FeedPurchaseDetail::class, 'purchase_detail_id');
    }

    public function feedType()
    {
        return $this->belongsTo(FeedType::class, 'feed_type_id');
    }

    public function consumptionLogs()
    {
        return $this->hasMany(\App\Models\StockConsumptionLog::class, 'feed_stock_id');
    }
}