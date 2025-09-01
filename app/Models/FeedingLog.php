<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeedingLog extends Model
{
    use HasFactory;

    protected $table = 'feeding_logs';

    protected $fillable = [
        'cycle_id',
        'user_id',
        'log_time',
        'notes',
        'total_quantity_kg',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'log_time' => 'datetime',
        'total_quantity_kg' => 'float',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function cycle()
    {
        return $this->belongsTo(\App\Models\CultivationCycle::class, 'cycle_id');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function stockConsumptions(): HasMany
    {
        return $this->hasMany(\App\Models\StockConsumptionLog::class, 'feeding_log_id');
    }

    public function getComputedTotalQuantityKgAttribute(): float
    {
        return (float) $this->stockConsumptions()->sum('quantity_consumed_kg');
    }
}