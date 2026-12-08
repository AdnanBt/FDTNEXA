<?php

namespace App\Services;

use App\Models\Company;
use App\Models\CompanyLicense;
use Illuminate\Support\Carbon;

class CompanyLicenseCapacity
{
    /**
     * Count all active company members.
     * Admins and technicians both consume seats.
     */
    public function activeMemberCount(Company $company): int
    {
        return $company->users()
            ->wherePivot('is_active', true)
            ->wherePivotIn('role', ['admin', 'technician'])
            ->count();
    }

    /**
     * Count invitations that are still pending
     * and have not expired.
     */
    public function pendingInvitationCount(Company $company): int
    {
        return $company->invitations()
            ->whereNull('accepted_at')
            ->where('expires_at', '>', now())
            ->count();
    }

    /**
     * Calculate occupied technician seats.
     */
    public function occupiedSeats(Company $company): int
    {
        return $this->activeMemberCount($company)
            + $this->pendingInvitationCount($company);
    }

    /**
     * Check whether another seat is available.
     */
    public function hasAvailableTechnicianSeat(
        Company $company,
        CompanyLicense $license
    ): bool {
        if (
            !$company->is_active ||
            $license->company_id !== $company->id ||
            !$license->isValid()
        ) {
            return false;
        }

        return $this->occupiedSeats($company)
            < $license->max_technicians;
    }

    /**
     * Return the number of remaining seats.
     */
    public function remainingTechnicianSeats(
        Company $company,
        CompanyLicense $license
    ): int {
        if (
            !$company->is_active ||
            $license->company_id !== $company->id ||
            !$license->isValid()
        ) {
            return 0;
        }

        return max(
            0,
            $license->max_technicians - $this->occupiedSeats($company)
        );
    }
}
