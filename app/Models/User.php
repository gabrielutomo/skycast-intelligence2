<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'last_login_at',
        'last_latitude',       // Tambahkan ini
        'last_longitude',      // Tambahkan ini
        'last_location_update', // Tambahkan ini
        'last_location_area',   // Tambahkan ini
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'last_location_update' => 'datetime', // Tambahkan ini
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Get the user's last login time in a readable format.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function lastLoginFormatted(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->last_login_at 
                ? $this->last_login_at->format('d/m/Y H:i:s')
                : 'Never logged in',
        );
    }

    /**
     * Get the user's location update time in a readable format.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function lastLocationUpdateFormatted(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->last_location_update 
                ? $this->last_location_update->format('d/m/Y H:i:s')
                : 'Never updated',
        );
    }

    /**
     * Scope a query to only include users who have logged in recently.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  int  $days
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeRecentlyActive($query, $days = 7)
    {
        return $query->whereNotNull('last_login_at')
                     ->where('last_login_at', '>=', now()->subDays($days));
    }

    /**
     * Scope a query to only include users with location data.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithLocation($query)
    {
        return $query->whereNotNull('last_latitude')
                     ->whereNotNull('last_longitude');
    }

    /**
     * Check if user is currently active (logged in within last 30 minutes).
     *
     * @return bool
     */
    public function getIsActiveAttribute()
    {
        return $this->last_login_at && 
               $this->last_login_at->greaterThan(now()->subMinutes(30));
    }

    /**
     * Check if user has location data.
     *
     * @return bool
     */
    public function getHasLocationAttribute()
    {
        return $this->last_latitude && $this->last_longitude;
    }

    /**
     * Get user's location coordinates as array.
     *
     * @return array|null
     */
    public function getLocationAttribute()
    {
        if (!$this->has_location) {
            return null;
        }

        return [
            'latitude' => $this->last_latitude,
            'longitude' => $this->last_longitude,
            'area' => $this->last_location_area,
            'updated_at' => $this->last_location_update,
            'updated_at_formatted' => $this->last_location_update_formatted
        ];
    }

    /**
     * Get the distance between user and another location.
     *
     * @param float $lat
     * @param float $lng
     * @return float|null Distance in kilometers
     */
    public function distanceTo($lat, $lng)
    {
        if (!$this->has_location) {
            return null;
        }

        $earthRadius = 6371; // Radius bumi dalam kilometer

        $latFrom = deg2rad($this->last_latitude);
        $lonFrom = deg2rad($this->last_longitude);
        $latTo = deg2rad($lat);
        $lonTo = deg2rad($lng);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));

        return $angle * $earthRadius;
    }

    /**
     * Update user's location.
     *
     * @param float $latitude
     * @param float $longitude
     * @param string|null $area
     * @return bool
     */
    public function updateLocation($latitude, $longitude, $area = null)
    {
        $this->last_latitude = $latitude;
        $this->last_longitude = $longitude;
        $this->last_location_update = now();
        
        if ($area) {
            $this->last_location_area = $area;
        } elseif (!$this->last_location_area) {
            $this->last_location_area = $this->calculateNearestArea($latitude, $longitude);
        }

        return $this->save();
    }

    /**
     * Calculate nearest area name based on coordinates.
     *
     * @param float $latitude
     * @param float $longitude
     * @return string
     */
    private function calculateNearestArea($latitude, $longitude)
    {
        // Daftar kecamatan di Bandar Lampung dengan koordinat
        $areas = [
            'Rajabasa' => [-5.36275, 105.2297],
            'Teluk Betung' => [-5.45000, 105.266667],
            'Sukarame' => [-5.40631, 105.25345],
            'Panjang' => [-5.47791, 105.28803],
            'Kedamaian' => [-5.43291, 105.27265],
            'Sukabumi' => [-5.40273, 105.28375],
            'Bumi Waras' => [-5.43487, 105.26758],
            'Tanjung Karang' => [-5.41667, 105.25833],
        ];

        $nearest = 'Bandar Lampung';
        $minDistance = PHP_FLOAT_MAX;

        foreach ($areas as $name => $coords) {
            $distance = sqrt(pow($latitude - $coords[0], 2) + pow($longitude - $coords[1], 2));
            if ($distance < $minDistance) {
                $minDistance = $distance;
                $nearest = $name;
            }
        }

        return $nearest;
    }
}