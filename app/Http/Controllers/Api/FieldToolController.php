<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FieldToolService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class FieldToolController extends Controller
{
    public function calculate(
        Request $request,
        FieldToolService $fieldToolService
    ): JsonResponse {
        $user = $request->user();

        // Require a verified email address.
        if (!$user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Please verify your email address before using the Field Tool.',
                'email_verified' => false,
            ], 403);
        }

        // Check paid or legacy access.
        $hasPaidAccess = $user->subscribed('field_tool');
        $hasLegacyAccess = $user->has_field_tool;

        // Check whether an existing trial is still active.
        $hasActiveTrial = $user->trial_ends_at
            && $user->trial_ends_at->isFuture();

        // Reject users whose previous trial has expired.
        if (
            !$hasPaidAccess &&
            !$hasLegacyAccess &&
            $user->trial_ends_at &&
            !$hasActiveTrial
        ) {
            return response()->json([
                'message' => 'Your Field Tool trial has expired. Please subscribe to continue.',
                'access_granted' => false,
            ], 403);
        }

        // Validate all nine engineering measurements.
        $data = $request->validate([
            'A' => ['required', 'numeric'],
            'B' => ['required', 'numeric'],
            'D' => ['required', 'numeric'],
            'F' => ['required', 'numeric'],
            'H' => ['required', 'numeric'],
            'J' => ['required', 'numeric'],
            'P' => ['required', 'numeric'],
            'M' => ['required', 'numeric'],
            'N' => ['required', 'numeric'],
        ]);        // Run the shared engineering calculation.
        try {
            $results = $fieldToolService->calculate($data);
        } catch (InvalidArgumentException $exception) {
            throw ValidationException::withMessages([
                'A' => [$exception->getMessage()],
            ]);
        }

        // Start the 7-day trial only after a successful
        // first calculation.
        if (
            !$hasPaidAccess &&
            !$hasLegacyAccess &&
            !$user->trial_ends_at
        ) {
            // Only set the trial if another request hasn't
            // already started it.
            \App\Models\User::query()
                ->whereKey($user->id)
                ->whereNull('trial_ends_at')
                ->update([
                    'trial_ends_at' => now()->addDays(7),
                ]);

            $user->refresh();
        }

        return response()->json([
            'message' => 'Field Tool calculation completed successfully.',
            'access_granted' => true,
            'results' => $results,
        ]);
    }
}
