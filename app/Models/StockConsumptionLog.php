<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockConsumptionLog extends Model
{
    use HasFactory;

    // Migration creates table named `stock_consumption_log`
    protected $table = 'stock_consumption_log';

    protected $fillable = [
        'feeding_log_id',
        'feed_stock_id',
        'quantity_consumed_kg',
    ];

    protected $casts = [
        'quantity_consumed_kg' => 'float',
    ];

    /**
     * The feeding log this consumption belongs to.
     */
    public function feedingLog()
    {
        return $this->belongsTo(FeedingLog::class, 'feeding_log_id');
    }

    /**
     * The feed stock batch that was consumed.
     */
    public function feedStock()
    {
        return $this->belongsTo(FeedStock::class, 'feed_stock_id');
    }
}