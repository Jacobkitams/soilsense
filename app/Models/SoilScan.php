<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SoilScan extends Model
{
    protected $fillable = [
        'user_id',
        'company_id',
        'image_path',
        'image_paths',
        'latitude',
        'longitude',
        'photo_latitude',
        'photo_longitude',
        'device_latitude',
        'device_longitude',
        'location_verified',
        'soil_type',
        'moisture_level',
        'nitrogen_estimate',
        'phosphorus_estimate',
        'potassium_estimate',
        'moisture_estimate',
        'health_score',
        'confidence_level',
        'recommendations',
        'analysis_result',
    ];

    protected $casts = [
        'location_verified' => 'boolean',
        'analysis_result' => 'array',
        'image_paths' => 'array',
    ];

    /**
     * Get the user that owns the soil scan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the company that owns the soil scan.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Scope a query to only include scans from a specific company.
     */
    public function scopeForCompany($query, $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    /**
     * Scope a query to only include scans from a specific user.
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * All storage paths for this scan's photos, in upload order. Falls
     * back to the single legacy image_path so scans created before
     * multi-photo support still render a normal one-image gallery.
     */
    public function allImagePaths(): array
    {
        if (! empty($this->image_paths)) {
            return $this->image_paths;
        }

        return $this->image_path ? [$this->image_path] : [];
    }
}


