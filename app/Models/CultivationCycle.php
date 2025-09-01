<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CultivationCycle extends Model
{
    use HasFactory;

    protected $table = 'cultivation_cycles';

    protected $fillable = [
        'pond_id',
        'name',               // jika ada nama siklus
        'start_date',
        'stocking_date',      // tanggal tebar / seeding
        'end_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_date'    => 'date',
        'stocking_date' => 'date',
        'end_date'      => 'date',
    ];

    public function pond()
    {
        return $this->belongsTo(\App\Models\Pond::class);
    }

    public function details()
    {
        return $this->hasMany(\App\Models\CycleDetail::class, 'cycle_id');
    }

    /**
     * Feeding logs terkait siklus ini.
     */
    public function feedingLogs()
    {
        return $this->hasMany(\App\Models\FeedingLog::class, 'cycle_id');
    }

    /**
     * Harvest events terkait siklus ini.
     */
    public function harvestEvents()
    {
        return $this->hasMany(\App\Models\HarvestEvent::class, 'cycle_id');
    }

    /**
     * Scope untuk cycles aktif (status = 'aktif')
     *
     * Usage: CultivationCycle::active()->get();
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }

    /**
     * Scope untuk cycles selesai (status = 'selesai')
     */
    public function scopeFinished($query)
    {
        return $query->where('status', 'selesai');
    }

    /**
     * Helper: jumlah total berat (kg) yang dipanen untuk siklus ini.
     * Performa: panggil setelah eager-loading harvestEvents.sales atau gunakan withSum.
     */
    public function getTotalHarvestedKgAttribute()
    {
        // jika relation sudah eager loaded
        if ($this->relationLoaded('harvestEvents')) {
            return $this->harvestEvents->sum(function($ev){
                return $ev->sales->sum('weight_kg');
            });
        }

        // fallback: hit DB (lebih efisien jika menggunakan withSum di query)
        return \App\Models\HarvestSale::whereIn('harvest_event_id', $this->harvestEvents()->pluck('id'))->sum('weight_kg');
    }

    /**
     * Update pond status when cycle is saved/updated to 'selesai'.
     */
    protected static function booted()
    {
        static::saved(function (self $cycle) {
            // jika status siklus adalah 'selesai', set pond ke 'Kosong'
            if ($cycle->status === 'selesai') {
                $pond = $cycle->pond;
                if ($pond && $pond->status !== 'Kosong') {
                    $pond->status = 'Kosong';
                    $pond->save();
                }
            }
        });
    }
}