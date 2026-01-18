<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
        'logo',
        'status',
    ];

    /**
     * Get the users for the company.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the soil scans for the company.
     */
    public function soilScans(): HasMany
    {
        return $this->hasMany(SoilScan::class);
    }

    /**
     * Get the plant scans for the company.
     */
    public function plantScans(): HasMany
    {
        return $this->hasMany(PlantScan::class);
    }

    /**
     * Get the activity logs for the company.
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * Scope a query to only include active companies.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
