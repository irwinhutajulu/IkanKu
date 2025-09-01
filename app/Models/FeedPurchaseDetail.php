<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeedPurchaseDetail extends Model
{
    use HasFactory;

    protected $table = 'feed_purchase_details';

    protected $fillable = [
        'purchase_id',
        'feed_type_id',
        'quantity_bags',
        'price_per_bag',
    ];

    protected $casts = [
        'price_per_bag' => 'decimal:2',
    ];

    public function purchase()
    {
        return $this->belongsTo(FeedPurchase::class, 'purchase_id');
    }

    public function feedType()
    {
        return $this->belongsTo(FeedType::class, 'feed_type_id');
    }
}