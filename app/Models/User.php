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
     * Check if user is currently active (logged in within last 30 minutes).
     *
     * @return bool
     */
    public function getIsActiveAttribute()
    {
        return $this->last_login_at && 
               $this->last_login_at->greaterThan(now()->subMinutes(30));
    }
}