<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CycleDetail extends Model
{
    use HasFactory;

    protected $table = 'cycle_details';

    protected $fillable = [
        'cycle_id',
        'fish_name',
        'base_size_cm',
        'seed_price_per_pcs',
        'quantity',
        'total_seed_cost',
    ];

    public function cycle()
    {
        return $this->belongsTo(CultivationCycle::class, 'cycle_id');
    }
}