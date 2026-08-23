<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlantScan extends Model
{
    protected $fillable = [
        'user_id',
        'company_id',
        'image_path',
        'plant_type',
        'identified_plant',
        'identification_confidence',
        'growth_stage',
        'latitude',
        'longitude',
        'detected_issue',
        'confidence_percentage',
        'severity_level',
        'likely_cause',
        'recommendations',
        'analysis_result',
        'source',
    ];

    protected $casts = [
        'analysis_result' => 'array',
    ];

    /**
     * Get the user that owns the plant scan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the company that owns the plant scan.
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
}
