<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeedPurchase extends Model
{
    use HasFactory;

    protected $table = 'feed_purchases';

    protected $fillable = [
        'purchase_date',
        'supplier',
        'total_cost',
        'notes',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'total_cost' => 'decimal:2',
    ];

    public function details()
    {
        return $this->hasMany(FeedPurchaseDetail::class, 'purchase_id');
    }
}