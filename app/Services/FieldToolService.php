<?php

namespace App\Services;

use InvalidArgumentException;

class FieldToolService
{
    /**
     * Calculate Field Tool engineering results.
     *
     * Uses the same formulas and validation rules
     * as the offline JavaScript calculator.
     */
    public function calculate(array $data): array
    {
        $inputs = [];

        // All nine measurements must come from the user.
        foreach (['A', 'B', 'D', 'F', 'H', 'J', 'P', 'M', 'N'] as $field) {
            if (
                !isset($data[$field]) ||
                !is_numeric($data[$field]) ||
                !is_finite((float) $data[$field])
            ) {
                throw new InvalidArgumentException(
                    "Invalid measurement: {$field}."
                );
            }

            $inputs[$field] = (float) $data[$field];
        }

        // User-entered measurements.
        $A = $inputs['A'];
        $B = $inputs['B'];
        $D = $inputs['D'];
        $F = $inputs['F'];
        $H = $inputs['H'];
        $J = $inputs['J'];
        $P = $inputs['P'];
        $M = $inputs['M'];
        $N = $inputs['N'];

        // Validate measurements.
        if (
            $A <= $B ||
            $D < 0 ||
            $F <= 0 ||
            $H <= $J ||
            $J < 0 ||
            $P < 0 ||
            $M <= 0
        ) {
            throw new InvalidArgumentException(
                'Please enter valid Field Tool measurements.'
            );
        }

        // Optimum Moisture (N) must be within ±2 percentage points of P.
        if ($N < ($P - 2) || $N > ($P + 2)) {
            throw new InvalidArgumentException(
                'Optimum Moisture (N) must be within ±2 of Moisture Content (P).'
            );
        }

        // Existing engineering formulas — unchanged.
        $C = $A - $B;
        $E = $C - $D;
        $G = $E / $F;
        $K = $H - $J;

        if (!is_finite($G) || $G <= 0) {
            throw new InvalidArgumentException(
                'Invalid Field Tool calculation.'
            );
        }

        $L = $K / $G;
        $Q = ($L / ($P + 100)) * 100;
        $compaction = ($Q / $M) * 100;

        if (
            !is_finite($Q) ||
            !is_finite($compaction)
        ) {
            throw new InvalidArgumentException(
                'Field Tool calculation produced an invalid result.'
            );
        }

        return [
            'valid' => true,
            'dryDensity' => $Q,
            'compaction' => $compaction,
            'optimumMoisture' => $N,
        ];
    }
}
