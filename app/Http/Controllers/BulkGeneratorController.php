<?php

namespace App\Http\Controllers;

use App\Services\SoilLayerGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Throwable;

class BulkGeneratorController extends Controller
{
    /**
     * Check whether the user has an active Bulk Generator subscription.
     */
    private function hasBulkAccess(Request $request): bool
    {
        return $request->user()->subscribed('bulk_generator');
    }

    public function index(Request $request)
    {
        if (!$this->hasBulkAccess($request)) {
            return redirect()
                ->route('pricing')
                ->with(
                    'error',
                    'A Bulk Generator subscription is required. Choose $5/month or $60/year to continue.'
                );
        }

        return view('tools.bulk-generator');
    }

    public function generate(Request $request, SoilLayerGenerator $generator)
    {
        // Protect the generation endpoint against direct POST requests.
        if (!$this->hasBulkAccess($request)) {
            abort(403, 'An active Bulk Generator subscription is required.');
        }

        $validated = $request->validate([
            'master_file'  => 'required|file|mimes:xlsx',
            'total_layers' => 'required|integer|min:2|max:30',
            'start_comp'   => 'required|numeric',
            'step_comp'    => 'required|numeric',
            'start_moist'  => 'required|numeric',
            'step_moist'   => 'required|numeric',
            'custom_dates' => 'nullable|string',
            'skip_fridays' => 'nullable|boolean',
        ]);

        $total = (int) $validated['total_layers'];

        // Optional custom dates: one date per layer.
        $customDates = [];
        $text = trim((string) ($validated['custom_dates'] ?? ''));

        if ($text !== '') {
            $customDates = array_map('trim', explode(',', $text));

            if (count($customDates) !== $total) {
                return back()->withInput()->with(
                    'error',
                    'You provided ' . count($customDates)
                    . " dates but need exactly {$total} dates."
                );
            }
        }

        $output = tempnam(sys_get_temp_dir(), 'soil_bulk_');

        try {
            $started = microtime(true);

            $generator->generate(
                $request->file('master_file')->getPathname(),
                $output,
                [
                    'total_layers' => $total,
                    'start_comp'   => (float) $validated['start_comp'],
                    'step_comp'    => (float) $validated['step_comp'],
                    'start_moist'  => (float) $validated['start_moist'],
                    'step_moist'   => (float) $validated['step_moist'],
                    'custom_dates' => $customDates,
                    'skip_fridays' => $request->boolean('skip_fridays', true),
                    'data_offset'  => 2,
                    'meta_offset'  => 3,
                ]
            );

            // Record successful bulk generation.
            try {
                DB::table('generation_logs')->insert([
                    'user_id'    => $request->user()->id,
                    'tool_type'  => 'bulk_generator',
                    'quantity'   => $total,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } catch (Throwable $logError) {
                Log::error(
                    'Bulk generation history could not be saved: '
                    . $logError->getMessage()
                );
            }

            Log::debug('Bulk generator finished', [
                'layers'  => $total,
                'seconds' => round(microtime(true) - $started, 3),
                'peak_mb' => round(memory_get_peak_usage(true) / 1048576),
            ]);
            // Remove unwanted buffered output before sending the Excel file.
            if (ob_get_level() > 0) {
                ob_clean();
            }            return response()
                ->download(
                    $output,
                    'Bulk_Generated_' . date('Ymd_His') . '.xlsx',
                    [
                        'Content-Type' =>
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    ]
                )
                ->deleteFileAfterSend(true);

        } catch (Throwable $e) {
            @unlink($output);

            Log::error('Bulk Generator Error: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
