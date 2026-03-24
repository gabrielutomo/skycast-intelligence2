<?php
// app/Models/RainfallData.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RainfallData extends Model
{
    protected $table = 'rainfall_data';
    
    protected $fillable = [
        'kecamatan',
        'kelurahan',
        'longitude',
        'latitude',
        'tanggal',
        'curah_hujan',
        'suhu',
        'kelembaban',
        'kecepatan_angin',
        'elevasi',
        'kemiringan',
        'jenis_lahan',
    ];
    
    protected $casts = [
        'tanggal' => 'date',
        'curah_hujan' => 'decimal:2',
        'suhu' => 'decimal:2',
        'kelembaban' => 'decimal:2',
        'kecepatan_angin' => 'decimal:2',
        'elevasi' => 'decimal:2',
        'kemiringan' => 'decimal:2',
        'longitude' => 'decimal:6',
        'latitude' => 'decimal:6',
    ];
    
    // Scope untuk query mudah
    public function scopeByKecamatan($query, $kecamatan)
    {
        return $query->where('kecamatan', $kecamatan);
    }
    
    public function scopeByDateRange($query, $start, $end)
    {
        return $query->whereBetween('tanggal', [$start, $end]);
    }
    
    public function scopeByMonth($query, $year, $month)
    {
        return $query->whereYear('tanggal', $year)->whereMonth('tanggal', $month);
    }
}