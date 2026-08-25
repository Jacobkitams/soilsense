<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlantScan extends Model
{
    /**
     * Ordinal ranking used to compare severities chronologically. A scan
     * with no severity_level is treated as Healthy (0) — that matches how
     * PlantHealthEstimator stores it: null severity specifically means the
     * condition was "Healthy", not "unknown".
     */
    private const SEVERITY_RANK = [
        'low' => 1,
        'medium' => 2,
        'high' => 3,
    ];

    protected $fillable = [
        'user_id',
        'company_id',
        'image_path',
        'image_paths',
        'plant_type',
        'identified_plant',
        'identification_confidence',
        'growth_stage',
        'plant_label',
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
        'image_paths' => 'array',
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

    /* -----------------------------------------------------------------
     * Feature 1: confidence-based honesty guardrail
     * ------------------------------------------------------------- */

    /**
     * Is the diagnosis itself too uncertain to present as a confident
     * headline? Treat a missing confidence the same as a low one — no
     * number at all is not a reason to look more sure of something.
     */
    public function isLowConfidence(): bool
    {
        return $this->confidence_percentage === null || $this->confidence_percentage < 50;
    }

    /**
     * Is the species identification itself shaky? Independent of
     * isLowConfidence() — the model can be unsure what plant it's looking
     * at while still being fairly sure about the visual symptoms, or vice
     * versa. Only applies when an identification was actually attempted
     * (identification_confidence is null for heuristic-fallback scans,
     * which already carry their own "vision was unavailable" banner).
     */
    public function isSpeciesUncertain(): bool
    {
        return $this->identification_confidence !== null && $this->identification_confidence < 50;
    }

    /* -----------------------------------------------------------------
     * Feature 3: trend tracking for scans sharing a plant_label
     * ------------------------------------------------------------- */

    private function severityRank(?string $severity): int
    {
        return self::SEVERITY_RANK[$severity] ?? 0;
    }

    /**
     * Up to $limit earlier scans (this user's own, same plant_label),
     * most recent first — the mini-timeline on the result page.
     */
    public function previousScansUnderLabel(int $limit = 5)
    {
        if (! $this->plant_label) {
            return collect();
        }

        // Ordered by id, not created_at: two scans can legitimately share
        // the same second-precision timestamp (e.g. seeded/tested in quick
        // succession), and a strict created_at comparison would then skip
        // the real previous scan entirely. id is auto-increment and always
        // matches true insertion order, with no collision risk.
        return static::where('user_id', $this->user_id)
            ->where('plant_label', $this->plant_label)
            ->where('id', '<', $this->id)
            ->orderByDesc('id')
            ->take($limit)
            ->get();
    }

    /**
     * 'Improving' | 'Worsening' | 'Stable' | null (no label, or this is the
     * first scan under that label — nothing to compare against yet).
     */
    public function trendVsPrevious(): ?string
    {
        if (! $this->plant_label) {
            return null;
        }

        $previous = static::where('user_id', $this->user_id)
            ->where('plant_label', $this->plant_label)
            ->where('id', '<', $this->id)
            ->orderByDesc('id')
            ->first();

        if (! $previous) {
            return null;
        }

        $currentRank = $this->severityRank($this->severity_level);
        $previousRank = $this->severityRank($previous->severity_level);

        return match (true) {
            $currentRank < $previousRank => 'Improving',
            $currentRank > $previousRank => 'Worsening',
            default => 'Stable',
        };
    }
}
