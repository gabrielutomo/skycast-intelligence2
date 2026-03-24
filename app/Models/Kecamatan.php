<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kecamatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_wilayah',
        'name',
        'name_en',
        'latitude',
        'longitude',
        'area_km2',
        'pop_2010',
        'pop_2020',
        'pop_2023',
        'admin_centre',
        'kelurahan_count',
        'postal_codes',
        'type',
        'avg_rainfall',
        'avg_flood_risk',
        'description',
        'status'
    ];

    public function rainfallData()
    {
        return $this->hasMany(RainfallData::class, 'kecamatan_id');
    }
}