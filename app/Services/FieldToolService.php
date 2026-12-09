<?php

namespace App\Services;

use InvalidArgumentException;

class FieldToolService
{
    /**
     * Calculate Field Tool engineering results.
     *
     * Uses the same formulas and validation rules
     * as the existing JavaScript offline calculator.
     */
    public function calculate(array $data): array
    {
        $inputs = [];

        foreach (['A', 'B', 'H', 'P', 'M', 'N'] as $field) {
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

        $A = $inputs['A'];
        $B = $inputs['B'];
        $H = $inputs['H'];
        $P = $inputs['P'];
        $M = $inputs['M'];
        $N = $inputs['N'];

        if (
            $A <= $B ||
            $H <= 306 ||
            $P < 0 ||
            $M <= 0
        ) {
            throw new InvalidArgumentException(
                'Please enter valid Field Tool measurements.'
            );
        }

        // Engineering constants.
        $D = 1694;
        $F = 1.56;
        $J = 306;

        // Existing Field Tool formulas.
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
