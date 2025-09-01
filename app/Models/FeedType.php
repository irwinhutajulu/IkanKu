<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeedType extends Model
{
    use HasFactory;

    protected $table = 'feed_types';

    protected $fillable = [
        'name',
        'brand',
        'weight_per_bag_kg',
    ];

    protected $casts = [
        'weight_per_bag_kg' => 'float',
    ];

    public function feedStocks()
    {
        return $this->hasMany(FeedStock::class, 'feed_type_id');
    }
}