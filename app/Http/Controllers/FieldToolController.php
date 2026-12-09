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

        $data = $request->validate([
            'A' => 'required|numeric',
            'B' => 'required|numeric',
            'H' => 'required|numeric',
            'P' => 'required|numeric',
            'M' => 'required|numeric',
            'N' => 'required|numeric',
            'project_title' => 'nullable|string|max:255',
            'contract_no' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Apply the shared engineering calculation and validation.
        // This is the same service that the mobile API will use.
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

        // 1. Inject Data
        $sheet->setCellValue('G18', $data['A']);
        $sheet->setCellValue('G19', $data['B']);
        $sheet->setCellValue('G26', $data['H']);
        $sheet->setCellValue('G35', $data['P']);
        $sheet->setCellValue('G31', $data['M']);
        $sheet->setCellValue('G32', $data['N']);

        $sheet->setCellValue('D10', date('Y-m-d'));

        // 2. Inject Custom Header Text (Centered)
        if (!empty($data['project_title'])) {
            $sheet->setCellValue('C5', $data['project_title']);
            $sheet->getStyle('C5')
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        if (!empty($data['contract_no'])) {
            $sheet->setCellValue('C6', $data['contract_no']);
            $sheet->getStyle('C6')
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // 3. Inject Logo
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

        // 4. Add FDTNexa watermark at the bottom-right (Row 40)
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

        // 5. Generate Excel file
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        $fileName = 'Field_Checklist_' . date('Ymd_His') . '.xlsx';

        $outputPath = tempnam(sys_get_temp_dir(), 'fdt_');

        try {
            $writer->save($outputPath);
        } catch (\Throwable $e) {
            @unlink($outputPath);
            throw $e;
        }

        // Record successful generation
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

        // Download Excel
        // Remove any accidental output that could corrupt the XLSX response.
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        return response()
            ->download($outputPath, $fileName)
            ->deleteFileAfterSend(true);
    }
}
