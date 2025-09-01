<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HarvestEvent extends Model
{
    use HasFactory;

    protected $table = 'harvest_events';

    protected $fillable = [
        'cycle_id',
        'user_id',
        'event_date',
        'notes',
        'selesai_panen',
    ];

    protected $casts = [
        'event_date' => 'date',
        'selesai_panen' => 'string',
    ];

    // selalu eager-load sales untuk kemudahan akses (opsional)
    protected $with = ['sales'];

    public function cycle()
    {
        return $this->belongsTo(CultivationCycle::class, 'cycle_id');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function sales()
    {
        return $this->hasMany(HarvestSale::class, 'harvest_event_id');
    }

    // accessor: total berat (kg) dari semua sales pada event ini
    public function getTotalWeightKgAttribute()
    {
        return $this->sales->sum('weight_kg');
    }

    // accessor: total pendapatan (sum subtotal_revenue)
    public function getTotalRevenueAttribute()
    {
        return $this->sales->sum('subtotal_revenue');
    }
}