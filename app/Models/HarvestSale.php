<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HarvestSale extends Model
{
    use HasFactory;

    protected $table = 'harvest_sales';

    protected $fillable = [
        'harvest_event_id',
        'buyer_id',
        'species',
        'fish_grade',
        'weight_kg',
        'price_per_kg',
        'subtotal_revenue',
    ];

    protected $casts = [
        'weight_kg' => 'float',
        'price_per_kg' => 'float',
        'subtotal_revenue' => 'float',
    ];

    public function event()
    {
        return $this->belongsTo(HarvestEvent::class, 'harvest_event_id');
    }

    public function buyer()
    {
        return $this->belongsTo(Buyer::class, 'buyer_id');
    }
}