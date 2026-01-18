<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogService
{
    /**
     * Log user activity
     *
     * @param string $activity
     * @param int|null $userId
     * @param int|null $companyId
     * @return ActivityLog
     */
    public function log(string $activity, ?int $userId = null, ?int $companyId = null): ActivityLog
    {
        $user = $userId ? \App\Models\User::find($userId) : Auth::user();

        return ActivityLog::create([
            'user_id' => $user->id,
            'company_id' => $companyId ?? $user->company_id,
            'activity' => $activity,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Log login activity
     */
    public function logLogin(int $userId): ActivityLog
    {
        return $this->log('User logged in', $userId);
    }

    /**
     * Log logout activity
     */
    public function logLogout(int $userId): ActivityLog
    {
        return $this->log('User logged out', $userId);
    }

    /**
     * Log soil scan creation
     */
    public function logSoilScanCreated(int $scanId, int $userId): ActivityLog
    {
        return $this->log("Created soil scan #$scanId", $userId);
    }

    /**
     * Log plant scan creation
     */
    public function logPlantScanCreated(int $scanId, int $userId): ActivityLog
    {
        return $this->log("Created plant scan #$scanId", $userId);
    }

    /**
     * Log user creation
     */
    public function logUserCreated(int $createdUserId, int $creatorId): ActivityLog
    {
        $createdUser = \App\Models\User::find($createdUserId);
        return $this->log("Created new user: {$createdUser->name} ({$createdUser->role})", $creatorId);
    }

    /**
     * Log company creation
     */
    public function logCompanyCreated(int $companyId, int $userId): ActivityLog
    {
        $company = \App\Models\Company::find($companyId);
        return $this->log("Created new company: {$company->name}", $userId);
    }

    /**
     * Log company status change
     */
    public function logCompanyStatusChanged(int $companyId, string $newStatus, int $userId): ActivityLog
    {
        $company = \App\Models\Company::find($companyId);
        return $this->log("Changed company '{$company->name}' status to: $newStatus", $userId);
    }
}
