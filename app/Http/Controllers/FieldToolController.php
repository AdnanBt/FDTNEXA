<?php

namespace App\Http\Controllers;

use App\Services\FieldToolService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class FieldToolController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Active subscription or existing legacy entitlement.
        if ($user->subscribed('field_tool') || $user->has_field_tool) {
            return view('tools.field-tool', [
                'is_trial' => false,
                'days_left' => 0,
            ]);
        }

        // Start the 7-day trial only for users who have never had one.
        if (!$user->trial_ends_at) {
            $user->update([
                'trial_ends_at' => now()->addDays(7),
            ]);

            $user->refresh();
        }

        // Allow access while the trial is active.
        if ($user->trial_ends_at->isFuture()) {
            $secondsLeft = now()->diffInSeconds($user->trial_ends_at);
            $daysLeft = (int) ceil($secondsLeft / 86400);

            return view('tools.field-tool', [
                'is_trial' => true,
                'days_left' => $daysLeft,
            ]);
        }

        return redirect()
            ->route('pricing')
            ->with(
                'error',
                'Your 7-day free trial has ended. Subscribe to the Field Tool for $3/month to continue.'
            );
    }

    public function generateExcel(
        Request $request,
        FieldToolService $fieldToolService
    ) {
        $user = $request->user();

        // Check paid or legacy access.
        $hasPaidAccess = $user->subscribed('field_tool');
        $hasLegacyAccess = $user->has_field_tool;

        // Check whether the user's 7-day trial is still active.
        $hasActiveTrial = $user->trial_ends_at
            && $user->trial_ends_at->isFuture();

        if (!$hasPaidAccess && !$hasLegacyAccess && !$hasActiveTrial) {
            abort(
                403,
                'Your Field Tool trial has expired. Please subscribe to continue.'
            );
        }

        // Validate all nine engineering measurements and seven details.
        $data = $request->validate([
            // Engineering measurements
            'A' => 'required|numeric',
            'B' => 'required|numeric',
            'D' => 'required|numeric',
            'F' => 'required|numeric',
            'H' => 'required|numeric',
            'J' => 'required|numeric',
            'P' => 'required|numeric',
            'M' => 'required|numeric',
            'N' => 'required|numeric',

            // Project and test information
            'project_title' => 'required|string|max:255',
            'contract_no' => 'required|string|max:255',
            'test_date' => 'required|date',
            'rfi_no' => 'nullable|string|max:255',
            'layer_ref' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'test_no' => 'required|integer|between:1,5',

            // Optional logo
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Apply the shared engineering calculation and validation.
        // This is the same service used by the mobile API.
        try {
            $fieldToolService->calculate($data);
        } catch (InvalidArgumentException $exception) {
            throw ValidationException::withMessages([
                'A' => [$exception->getMessage()],
            ]);
        }

        $templatePath = storage_path('app/templates/N10-9610.xlsx');

        if (!file_exists($templatePath)) {
            abort(500, 'Master Excel template not found at ' . $templatePath);
        }

        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();

        // Test number selects the Excel column:
        // 1 = G, 2 = H, 3 = I, 4 = J, 5 = K.
        $testColumn = chr(ord('G') + (int) $data['test_no'] - 1);

        // Measurement and formula rows.
        // Clear existing sample values from all five test columns.
        // Row 16 test headings are deliberately preserved.
        $rowsToClear = [
            18, 19, 20, 21, 22, 23, 24,
            26, 27, 28, 29,
            31, 32, 35, 36, 37,
        ];

        foreach (['G', 'H', 'I', 'J', 'K'] as $column) {
            foreach ($rowsToClear as $row) {
                $sheet->setCellValue($column . $row, null);
            }
        }

        // 1. Inject the nine user-entered measurements.
        $measurementCells = [
            18 => 'A',
            19 => 'B',
            21 => 'D',
            23 => 'F',
            26 => 'H',
            27 => 'J',
            31 => 'M',
            32 => 'N',
            35 => 'P',
        ];

        foreach ($measurementCells as $row => $field) {
            $sheet->setCellValue(
                $testColumn . $row,
                (float) $data[$field]
            );
        }

        // 2. Insert engineering formulas into the selected test column.
        $sheet->setCellValue(
            $testColumn . '20',
            '=' . $testColumn . '18-' . $testColumn . '19'
        );

        $sheet->setCellValue(
            $testColumn . '22',
            '=' . $testColumn . '20-' . $testColumn . '21'
        );

        $sheet->setCellValue(
            $testColumn . '24',
            '=' . $testColumn . '22/' . $testColumn . '23'
        );

        $sheet->setCellValue(
            $testColumn . '28',
            '=' . $testColumn . '26-' . $testColumn . '27'
        );

        $sheet->setCellValue(
            $testColumn . '29',
            '=' . $testColumn . '28/' . $testColumn . '24'
        );

        $sheet->setCellValue(
            $testColumn . '36',
            '=' . $testColumn . '29/(' . $testColumn . '35+100)*100'
        );

        $sheet->setCellValue(
            $testColumn . '37',
            '=' . $testColumn . '36/' . $testColumn . '31*100'
        );

        // 3. Inject project and test information.
        $headerCells = [
            'C5' => $data['project_title'],
            'C6' => $data['contract_no'],
            'D9' => $data['rfi_no'] ?? '',
            'D12' => $data['layer_ref'] ?? '',
            'D14' => $data['location'] ?? '',
        ];

        foreach ($headerCells as $cell => $value) {
            $sheet->setCellValue($cell, $value);

            $sheet->getStyle($cell)
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // Use the date supplied by the user, not the server's current date.
        $testDate = \DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $data['test_date']
        );

        if (!$testDate) {
            throw ValidationException::withMessages([
                'test_date' => ['Please enter a valid test date.'],
            ]);
        }

        $sheet->setCellValue(
            'D10',
            Date::PHPToExcel($testDate)
        );

        // 4. Inject optional company logo.
        if ($request->hasFile('logo')) {
            $imagePath = $request->file('logo')->getPathname();

            $drawing = new Drawing();
            $drawing->setName('Logo');
            $drawing->setPath($imagePath);
            $drawing->setCoordinates('A1');

            $drawing->setResizeProportional(false);
            $drawing->setWidth(760);
            $drawing->setHeight(100);

            $drawing->setOffsetX(5);
            $drawing->setOffsetY(2);

            $drawing->setWorksheet($sheet);
        }

        // 5. Add FDTNexa watermark at the bottom-right.
        $watermarkPath = public_path('images/fdtnexa-logo.png');

        if (file_exists($watermarkPath)) {
            $watermark = new Drawing();

            $watermark->setName('FDTNexa Watermark');
            $watermark->setDescription('FDTNexa Branding');
            $watermark->setPath($watermarkPath);

            $watermark->setCoordinates('K40');

            $watermark->setResizeProportional(true);
            $watermark->setWidth(50);

            $watermark->setOffsetX(5);
            $watermark->setOffsetY(2);

            $watermark->setWorksheet($sheet);
        }

        // 6. Generate Excel file.
$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
$writer->setPreCalculateFormulas(true);

$fileName = 'Field_Checklist_' . date('Ymd_His') . '.xlsx';

$outputPath = tempnam(sys_get_temp_dir(), 'fdt_');

try {
    $writer->save($outputPath);
} catch (\Throwable $e) {
    @unlink($outputPath);
    throw $e;
}
        // 7. Record successful generation.
        try {
            DB::table('generation_logs')->insert([
                'user_id' => $user->id,
                'tool_type' => 'field_tool',
                'quantity' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $logError) {
            Log::error(
                'Field Tool generation history could not be saved: '
                . $logError->getMessage()
            );
        }

        // 8. Download Excel.
        // Remove accidental output that could corrupt the XLSX response.
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        return response()
            ->download($outputPath, $fileName)
            ->deleteFileAfterSend(true);
    }
}
