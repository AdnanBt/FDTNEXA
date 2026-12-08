<?php

namespace App\Services;

use App\Models\User;

class CompanyOfflineAuthorization
{
    /**
     * Determine whether a user can access
     * the company offline Field Tool.
     */
    public function userCanAccessOfflineFieldTool(User $user): bool
    {
        // 1. Find an active membership in an active company.
        // Only admin and technician roles are permitted.
        $company = $user->companies()
            ->where('companies.is_active', true)
            ->wherePivot('is_active', true)
            ->wherePivotIn('role', ['admin', 'technician'])
            ->first();

        if (!$company) {
            return false;
        }

        // 2. Find a valid active company license.
        $license = $company->licenses()
            ->where('status', 'active')
            ->latest()
            ->first();

        if (!$license || !$license->isValid()) {
            return false;
        }

        // 3. Confirm this user has an active,
        // non-revoked device under this license.
        return $license->devices()
            ->where('user_id', $user->id)
            ->where('is_active', true)
            ->whereNull('revoked_at')
            ->exists();
    }
}
