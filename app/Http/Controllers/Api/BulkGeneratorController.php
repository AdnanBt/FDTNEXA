<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SoilLayerGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class BulkGeneratorController extends Controller
{
    public function generate(Request $request, SoilLayerGenerator $generator)
    {
        $user = $request->user();

        if (!$user || !$user->subscribed('bulk_generator')) {
            return response()->json([
                'message' => 'An active Bulk Generator subscription is required. Choose $5/month or $60/year to continue.',
            ], 403);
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

        $customDates = [];
        $text = trim((string) ($validated['custom_dates'] ?? ''));

        if ($text !== '') {
            $customDates = array_map('trim', explode(',', $text));

            if (count($customDates) !== $total) {
                return response()->json([
                    'message' => 'You provided ' . count($customDates)
                        . " dates but need exactly {$total} dates.",
                ], 422);
            }
        }

        $output = tempnam(sys_get_temp_dir(), 'soil_bulk_mobile_');

        if ($output === false) {
            return response()->json([
                'message' => 'Could not create a temporary Excel file.',
            ], 500);
        }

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

            // TEMPORARY: inspect generated Excel ZIP signature.
            $debugBytes = file_get_contents($output, false, null, 0, 8);

            Log::debug('Bulk Excel output file inspection', [
                'exists' => is_file($output),
                'size' => filesize($output),
                'first_bytes' => bin2hex($debugBytes ?: ''),
                'signature' => substr($debugBytes ?: '', 0, 2),
            ]);

            try {
                DB::table('generation_logs')->insert([
                    'user_id'    => $user->id,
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

            Log::debug('Mobile Bulk generator finished', [
                'layers'  => $total,
                'seconds' => round(microtime(true) - $started, 3),
                'peak_mb' => round(memory_get_peak_usage(true) / 1048576),
            ]);

            // TEMPORARY: inspect output before Excel download.
            $buffers = ob_get_status(true);
            $bufferLengths = [];

            foreach ($buffers as $buffer) {
                $bufferLengths[] = [
                    'name' => $buffer['name'] ?? null,
                    'buffer_used' => $buffer['buffer_used'] ?? null,
                ];
            }

                        $sentFile = null;
            $sentLine = null;
            $headersAlreadySent = headers_sent($sentFile, $sentLine);

            $pendingOutput = ob_get_contents();

            Log::debug('Bulk download output buffer inspection', [
                'output_buffer_length' => ob_get_length(),
                'pending_output_hex' => bin2hex($pendingOutput ?: ''),
                'pending_output_json' => json_encode($pendingOutput),
                'buffers' => $bufferLengths,
                'headers_sent' => $headersAlreadySent,
                'headers_sent_file' => $sentFile,
                'headers_sent_line' => $sentLine,
            ]);
// Remove the confirmed unwanted CRLF bytes before sending binary Excel.
if (ob_get_level() > 0) {
    ob_clean();
}
            return response()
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

            Log::error('Mobile Bulk Generator Error: ' . $e->getMessage());

            return response()->json([
                'message' => 'Bulk Excel generation failed: ' . $e->getMessage(),
            ], 500);
        }
    }
}
