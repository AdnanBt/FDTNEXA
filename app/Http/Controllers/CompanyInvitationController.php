<?php

namespace App\Http\Controllers;

use App\Mail\CompanyTechnicianInvitation;
use App\Models\Company;
use App\Models\CompanyInvitation;
use App\Models\User;
use App\Services\CompanyLicenseCapacity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CompanyInvitationController extends Controller
{
    /**
     * Create and send a technician invitation.
     */
    public function store(
        Request $request,
        CompanyLicenseCapacity $capacity
    ) {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $user = $request->user();

        $membership = $user->companies()
            ->wherePivot('role', 'admin')
            ->wherePivot('is_active', true)
            ->where('companies.is_active', true)
            ->first();

        if (!$membership) {
            abort(403, 'Only active company administrators can invite technicians.');
        }

        $email = Str::lower($validated['email']);
        $plainToken = Str::random(64);

        $invitation = DB::transaction(function () use (
            $membership,
            $user,
            $email,
            $plainToken,
            $capacity
        ) {
            $company = Company::query()
                ->whereKey($membership->id)
                ->lockForUpdate()
                ->firstOrFail();

            $isAdmin = $company->users()
                ->where('users.id', $user->id)
                ->wherePivot('role', 'admin')
                ->wherePivot('is_active', true)
                ->exists();

            if (!$company->is_active || !$isAdmin) {
                abort(403, 'Your company administrator access is inactive.');
            }

            $license = $company->licenses()
                ->where('status', 'active')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            if (!$license || !$license->isValid()) {
                throw ValidationException::withMessages([
                    'email' => 'Your company does not have a valid active license.',
                ]);
            }

            $duplicate = $company->invitations()
                ->whereRaw('LOWER(email) = ?', [$email])
                ->whereNull('accepted_at')
                ->where('expires_at', '>', now())
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'email' => 'A pending invitation already exists for this email.',
                ]);
            }

            $existingUser = User::whereRaw('LOWER(email) = ?', [$email])
                ->first();

            if (
                $existingUser &&
                DB::table('company_user')
                    ->where('user_id', $existingUser->id)
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    'email' => 'This user already belongs to a company.',
                ]);
            }

            if (!$capacity->hasAvailableTechnicianSeat($company, $license)) {
                throw ValidationException::withMessages([
                    'email' => 'Your company has reached its technician seat limit.',
                ]);
            }

            return CompanyInvitation::create([
                'company_id' => $company->id,
                'invited_by' => $user->id,
                'email' => $email,
                'role' => 'technician',
                'token_hash' => hash('sha256', $plainToken),
                'expires_at' => now()->addDays(7),
            ]);
        }, 3);

        $acceptUrl = route('company.invitations.show', [
    'token' => $plainToken,
]);

        Mail::to($invitation->email)->send(
            new CompanyTechnicianInvitation(
                $invitation->load('company'),
                $acceptUrl
            )
        );

        return back()->with(
            'status',
            'Technician invitation created successfully.'
        );
    }

    /**
     * Display an invitation.
     */
    public function show(Request $request, string $token)
    {
        $invitation = CompanyInvitation::query()
            ->where('token_hash', hash('sha256', $token))
            ->with('company')
            ->firstOrFail();

        abort_unless(
            $invitation->isPending(),
            410,
            'This invitation has expired or has already been accepted.'
        );

        abort_unless(
            $invitation->company &&
            $invitation->company->is_active,
            403,
            'This company is not active.'
        );

        abort_unless(
            Str::lower($request->user()->email) ===
            Str::lower($invitation->email),
            403,
            'This invitation belongs to a different email address.'
        );

        return view('company.invitations.show', compact('invitation', 'token'));
    }

    /**
     * Accept a technician invitation.
     */
    public function accept(
        Request $request,
        string $token,
        CompanyLicenseCapacity $capacity
    ) {
        $user = $request->user();

        $tokenHash = hash('sha256', $token);

        // Find the invitation first so we know which company to lock.
        $initialInvitation = CompanyInvitation::query()
            ->where('token_hash', $tokenHash)
            ->firstOrFail();

        DB::transaction(function () use (
            $initialInvitation,
            $tokenHash,
            $user,
            $capacity
        ) {
            // Always lock the company first to serialize seat changes.
            $company = Company::query()
                ->whereKey($initialInvitation->company_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Re-fetch and lock the invitation.
            $invitation = CompanyInvitation::query()
                ->whereKey($initialInvitation->id)
                ->where('token_hash', $tokenHash)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$invitation->isPending()) {
                throw ValidationException::withMessages([
                    'invitation' => 'This invitation has expired or has already been accepted.',
                ]);
            }

            if (!$company->is_active) {
                throw ValidationException::withMessages([
                    'invitation' => 'This company is not active.',
                ]);
            }

            if (
                Str::lower($user->email) !==
                Str::lower($invitation->email)
            ) {
                throw ValidationException::withMessages([
                    'invitation' => 'You must log in with the email address that received this invitation.',
                ]);
            }

            if ($invitation->role !== 'technician') {
                abort(403, 'Invalid invitation role.');
            }

            // A user can belong to only one company.
            $alreadyMember = DB::table('company_user')
                ->where('user_id', $user->id)
                ->exists();

            if ($alreadyMember) {
                throw ValidationException::withMessages([
                    'invitation' => 'Your account already belongs to a company.',
                ]);
            }

            // Confirm the company still has a valid license.
            $license = $company->licenses()
                ->where('status', 'active')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            if (!$license || !$license->isValid()) {
                throw ValidationException::withMessages([
                    'invitation' => 'The company does not have a valid active license.',
                ]);
            }

            // The current pending invitation already reserves this seat.
            // Do not require an additional free seat.
            if (
                $capacity->occupiedSeats($company) >
                $license->max_technicians
            ) {
                throw ValidationException::withMessages([
                    'invitation' => 'The company license seat limit has changed. Contact your company administrator.',
                ]);
            }

            // Convert the reserved invitation seat into an active member seat.
            $company->users()->attach($user->id, [
                'role' => 'technician',
                'is_active' => true,
            ]);

            $invitation->update([
                'accepted_at' => now(),
            ]);
        }, 3);

        return redirect()
            ->route('dashboard')
            ->with('status', 'You successfully joined the company.');
    }
}
