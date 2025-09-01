<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pond extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'area_m2',
        'status',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'area_m2'  => 'float',
        'latitude' => 'float',
        'longitude'=> 'float',
    ];

    // relasi ke cultivation cycles
    public function cycles()
    {
        return $this->hasMany(CultivationCycle::class);
    }
}