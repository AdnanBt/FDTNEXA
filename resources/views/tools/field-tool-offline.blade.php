
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0B1220">

    <title>FDTNexa | Offline Field Tool</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: #0B1220;
            color: #e2e8f0;
        }

        .field-card {
            background: #111C2D;
            border: 1px solid #26364b;
            border-radius: 16px;
        }

        .field-input {
            width: 100%;
            background: #0B1220;
            border: 1px solid #334155;
            border-radius: 9px;
            color: white;
            padding: 11px 13px;
            outline: none;
        }

        .field-input:focus {
            border-color: #06B6D4;
            box-shadow: 0 0 0 2px #06b6d433;
        }

        .field-label {
            display: block;
            color: #cbd5e1;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .result-card {
            background: #0B2635;
            border: 1px solid #155e75;
            border-radius: 12px;
            padding: 16px;
        }

        .primary-btn {
            background: linear-gradient(135deg, #0891b2, #0d9488);
            color: white;
            border-radius: 10px;
            padding: 13px 20px;
            font-weight: 700;
            transition: .2s;
        }

        .primary-btn:hover {
            filter: brightness(1.12);
        }

        .primary-btn:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .theme-toggle {
            background: #1e293b;
            color: #f8fafc;
            border: 1px solid #475569;
            border-radius: 10px;
            padding: 9px 14px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        .theme-toggle:hover {
            border-color: #06b6d4;
        }

        /* Sunlight mode */

        body.light-mode {
            background: #f1f5f9;
            color: #0f172a;
        }

        body.light-mode .field-card {
            background: #ffffff;
            border-color: #cbd5e1;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .05);
        }

        body.light-mode .field-input {
            background: #ffffff;
            color: #0f172a;
            border-color: #94a3b8;
        }

        body.light-mode .field-input::placeholder {
            color: #64748b;
        }

        body.light-mode .field-label {
            color: #1e293b;
        }

        body.light-mode .result-card {
            background: #e0f2fe;
            border-color: #7dd3fc;
        }

        body.light-mode .primary-btn {
            background: #0891b2;
            color: #ffffff;
        }

        body.light-mode .theme-toggle {
            background: #ffffff;
            color: #0f172a;
            border-color: #94a3b8;
        }

        body.light-mode .text-slate-400,
        body.light-mode .text-slate-500 {
            color: #475569 !important;
        }

        body.light-mode .text-cyan-400 {
            color: #0e7490 !important;
        }

        body.light-mode .text-cyan-300 {
            color: #075985 !important;
        }

        body.light-mode .text-emerald-300 {
            color: #166534 !important;
        }

        body.light-mode .border-emerald-800 {
            border-color: #86efac !important;
        }

        body.light-mode .bg-emerald-950\/50 {
            background: #dcfce7 !important;
        }

        body.light-mode .bg-emerald-400 {
            background: #16a34a !important;
        }

        body.light-mode .text-2xl,
        body.light-mode .text-3xl,
        body.light-mode .text-4xl {
            color: #0f172a;
        }

        button:focus-visible,
        input:focus-visible {
            outline: 2px solid #06b6d4;
            outline-offset: 2px;
        }
    </style>
</head>

<body class="min-h-screen antialiased">

<div class="max-w-6xl mx-auto px-4 py-6 sm:px-6 lg:px-8">

    <!-- Header -->

    <header class="flex flex-wrap items-center justify-between gap-4 mb-8">

        <div>
            <div class="text-2xl font-bold tracking-wide">
                FDT<span class="text-cyan-400">Nexa</span>
            </div>

            <p class="text-xs text-slate-400 mt-1">
                Field Density Testing Software
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">

            <button
                type="button"
                id="themeToggle"
                class="theme-toggle"
                aria-label="Switch to sunlight mode"
            >
                Light Mode
            </button>

            <div class="flex items-center gap-2 rounded-full border border-emerald-800 bg-emerald-950/50 px-4 py-2">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>

                <span class="text-xs font-semibold text-emerald-300">
                    Offline Workspace
                </span>
            </div>

        </div>

    </header>

    <!-- Page heading -->

    <div class="mb-7">

        <p class="text-cyan-400 text-xs font-bold uppercase tracking-widest">
            Engineering Tools
        </p>

        <h1 class="text-3xl sm:text-4xl font-bold mt-2">
            Field Density Test
        </h1>

        <p class="text-slate-400 mt-2 text-sm">
            Calculate field density and generate Excel reports without an internet connection.
        </p>

    </div>

    <form id="offlineFieldForm" class="space-y-6">

        <!-- 01. Project Information -->

        <section class="field-card p-5 sm:p-6">

            <div class="mb-5">
                <h2 class="text-lg font-bold">01. Project Information</h2>

                <p class="text-sm text-slate-400 mt-1">
                    Enter your project details and company branding.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 gap-5">

                <div>
                    <label class="field-label" for="project_title">
                        Project Title
                    </label>

                    <input
                        class="field-input"
                        type="text"
                        id="project_title"
                        maxlength="255"
                        placeholder="Enter project title"
                    >
                </div>

                <div>
                    <label class="field-label" for="contract_no">
                        Contract Number
                    </label>

                    <input
                        class="field-input"
                        type="text"
                        id="contract_no"
                        maxlength="255"
                        placeholder="Enter contract number"
                    >
                </div>

                <div>
                    <label class="field-label" for="test_date">
                        Test Date
                    </label>

                    <input
                        class="field-input"
                        type="date"
                        id="test_date"
                        required
                    >
                </div>

                <div>
                    <label class="field-label" for="company_logo">
                        Company Logo (Optional)
                    </label>

                    <input
                        class="field-input text-sm"
                        type="file"
                        id="company_logo"
                        accept="image/png,image/jpeg"
                    >

                    <p class="text-xs text-slate-500 mt-2">
                        PNG or JPG - Maximum 2 MB - 760 x 100 px recommended
                    </p>
                </div>

                <div>
                    <label class="field-label" for="rfi_no">
                        RFI Number
                    </label>

                    <input
                        class="field-input"
                        type="text"
                        id="rfi_no"
                        maxlength="255"
                        placeholder="Enter RFI number"
                    >
                </div>

                <div>
                    <label class="field-label" for="layer_ref">
                        Layer Reference
                    </label>

                    <input
                        class="field-input"
                        type="text"
                        id="layer_ref"
                        maxlength="255"
                        placeholder="Enter layer reference"
                    >
                </div>

                <div>
                    <label class="field-label" for="location">
                        Location
                    </label>

                    <input
                        class="field-input"
                        type="text"
                        id="location"
                        maxlength="255"
                        placeholder="Enter test location"
                    >
                </div>

                <div>
                    <label class="field-label" for="zone_identifier">
                        Zone Identifier
                    </label>

                    <input
                        class="field-input"
                        type="text"
                        id="zone_identifier"
                        maxlength="255"
                        placeholder="Enter zone identifier"
                    >
                </div>

                <div>
                    <label class="field-label" for="zone_reference">
                        Zone Reference
                    </label>

                    <input
                        class="field-input"
                        type="text"
                        id="zone_reference"
                        maxlength="255"
                        placeholder="Enter zone reference"
                    >
                </div>

                <div>
                    <label class="field-label" for="test_no">
                        Test Number
                    </label>

                    <input
                        class="field-input"
                        type="number"
                        id="test_no"
                        min="1"
                        max="5"
                        step="1"
                        placeholder="Enter test number (1-5)"
                    >
                </div>

            </div>

        </section>

        <!-- 02. Field Measurements -->

        <section class="field-card p-5 sm:p-6">

            <div class="mb-5">
                <h2 class="text-lg font-bold">02. Field Measurements</h2>

                <p class="text-sm text-slate-400 mt-1">
                    Enter the measurements collected at the construction site.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 gap-5">

                <div>
                    <label class="field-label" for="A">
                        A - Sand Before (g)
                    </label>

                    <input
                        class="field-input measurement"
                        type="number"
                        id="A"
                        step="any"
                        min="0"
                        required
                        placeholder="e.g. 9740"
                    >
                </div>

                <div>
                    <label class="field-label" for="B">
                        B - Sand After (g)
                    </label>

                    <input
                        class="field-input measurement"
                        type="number"
                        id="B"
                        step="any"
                        min="0"
                        required
                        placeholder="e.g. 3380"
                    >
                </div>

                <div>
                    <label class="field-label" for="D">
                        D - Weight of Sand in Cone (g)
                    </label>

                    <input
                        class="field-input measurement"
                        type="number"
                        id="D"
                        step="any"
                        min="0"
                        required
                        placeholder="Enter cone sand weight"
                    >
                </div>

                <div>
                    <label class="field-label" for="F">
                        F - Unit Weight of Sand (g/cm3)
                    </label>

                    <input
                        class="field-input measurement"
                        type="number"
                        id="F"
                        step="any"
                        min="0.000001"
                        required
                        placeholder="Enter unit weight of sand"
                    >
                </div>

                <div>
                    <label class="field-label" for="H">
                        H - Wet Soil (g)
                    </label>

                    <input
                        class="field-input measurement"
                        type="number"
                        id="H"
                        step="any"
                        min="0"
                        required
                        placeholder="e.g. 6500"
                    >
                </div>

                <div>
                    <label class="field-label" for="J">
                        J - Weight of Container (g)
                    </label>

                    <input
                        class="field-input measurement"
                        type="number"
                        id="J"
                        step="any"
                        min="0"
                        required
                        placeholder="Enter container weight"
                    >
                </div>

                <div>
                    <label class="field-label" for="P">
                        P - Moisture Content (%)
                    </label>

                    <input
                        class="field-input measurement"
                        type="number"
                        id="P"
                        step="any"
                        min="0"
                        required
                        placeholder="e.g. 8"
                    >
                </div>

            </div>

        </section>

        <!-- 03. Proctor Reference -->

        <section class="field-card p-5 sm:p-6">

            <div class="mb-5">
                <h2 class="text-lg font-bold">03. Proctor Reference</h2>

                <p class="text-sm text-slate-400 mt-1">
                    Enter the laboratory reference values.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 gap-5">

                <div>
                    <label class="field-label" for="M">
                        M - Maximum Dry Density
                    </label>

                    <input
                        class="field-input measurement"
                        type="number"
                        id="M"
                        step="any"
                        min="0.000001"
                        required
                    >
                </div>

                <div>
                    <label class="field-label" for="N">
                        N - Optimum Moisture (%)
                    </label>

                    <input
                        class="field-input measurement"
                        type="number"
                        id="N"
                        step="any"
                        required
                    >
                </div>

                <div>
                    <label class="field-label" for="O">
                        O - Specified Compaction (%)
                    </label>

                    <input
                        class="field-input measurement"
                        type="number"
                        id="O"
                        step="any"
                        min="0"
                        max="100"
                        value="95"
                        required
                    >
                </div>

            </div>

        </section>

        <!-- 04. Live Results -->

        <section class="field-card p-5 sm:p-6">

            <div class="mb-5">
                <h2 class="text-lg font-bold">04. Live Calculation Results</h2>

                <p class="text-sm text-slate-400 mt-1">
                    Results update automatically as you enter measurements.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-4">

                <div class="result-card">

                    <p class="text-xs text-cyan-300 font-semibold">
                        Dry Density (Q)
                    </p>

                    <p
                        id="dryDensity"
                        class="text-2xl sm:text-3xl font-bold mt-2"
                    >
                        -
                    </p>

                </div>

                <div class="result-card">

                    <p class="text-xs text-cyan-300 font-semibold">
                        Compaction
                    </p>

                    <p
                        id="compaction"
                        class="text-2xl sm:text-3xl font-bold mt-2"
                    >
                        -
                    </p>

                    <p
                        id="compactionStatus"
                        class="text-sm font-bold mt-2"
                    ></p>

                </div>

            </div>

            <p
                id="calculationStatus"
                class="text-sm text-slate-400 mt-4"
                aria-live="polite"
            >
                Enter your measurements to calculate results.
            </p>

        </section>

        <!-- 05. Generate Report -->

        <section class="field-card p-5 sm:p-6">

            <h2 class="text-lg font-bold">
                05. Generate Excel Report
            </h2>

            <p class="text-sm text-slate-400 mt-2 mb-5">
                Generate your Excel workbook using the original FDTNexa template.
            </p>

            <button
                type="submit"
                id="generateButton"
                class="primary-btn w-full sm:w-auto"
                disabled
            >
                Generate &amp; Download Excel
            </button>

            <p
                id="generationStatus"
                class="text-sm text-slate-400 mt-4"
                aria-live="polite"
            ></p>

        </section>

        <!-- 06. Saved Reports -->

        <section class="field-card p-5 sm:p-6">

            <div class="mb-5">

                <h2 class="text-lg font-bold">
                    06. Saved Field Reports
                </h2>

                <p class="text-sm text-slate-400 mt-1">
                    Access Excel reports saved on this device.
                </p>

            </div>

            <div id="savedReportsList" class="space-y-3">
                <p class="text-sm text-slate-400">
                    Loading saved reports...
                </p>
            </div>

        </section>

    </form>

    <!-- Footer -->

    <footer class="text-center text-xs text-slate-500 mt-10 pb-5">

        &copy; {{ date('Y') }} FDTNexa - Geotechnical Engineering Software

        <br>

        Product of DreamForge Studio

    </footer>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {

    'use strict';

    const form = document.getElementById('offlineFieldForm');

    const fields = [
        'A', 'B', 'D', 'F', 'H',
        'J', 'P', 'M', 'N', 'O'
    ];

    const dryDensityElement =
        document.getElementById('dryDensity');

    const compactionElement =
        document.getElementById('compaction');

    const compactionStatus =
        document.getElementById('compactionStatus');

    const calculationStatus =
        document.getElementById('calculationStatus');

    const generateButton =
        document.getElementById('generateButton');

    const generationStatus =
        document.getElementById('generationStatus');

    const savedReportsList =
        document.getElementById('savedReportsList');

    const themeToggle =
        document.getElementById('themeToggle');

    const logoInput =
        document.getElementById('company_logo');

    const api = window.FDTNexaOfflineFieldTool;

    let currentResults = null;

    let isGenerating = false;

    // --------------------------------------------------
    // Theme switching
    // --------------------------------------------------

    themeToggle.addEventListener('click', () => {

        const isLight =
            document.body.classList.toggle('light-mode');

        themeToggle.textContent = isLight
            ? 'Dark Mode'
            : 'Light Mode';

        themeToggle.setAttribute(
            'aria-label',
            isLight
                ? 'Switch to dark mode'
                : 'Switch to sunlight mode'
        );

    });

    // --------------------------------------------------
    // Local date
    // --------------------------------------------------

    const today = new Date();

    const localDate = [
        today.getFullYear(),
        String(today.getMonth() + 1).padStart(2, '0'),
        String(today.getDate()).padStart(2, '0')
    ].join('-');

    document.getElementById('test_date').value = localDate;

    // --------------------------------------------------
    // Get measurement data
    // --------------------------------------------------

    function getData() {

        return Object.fromEntries(

            fields.map(id => [

                id,

                document.getElementById(id).value

            ])

        );

    }

    // --------------------------------------------------
    // Saved reports management
    // --------------------------------------------------

    async function loadSavedReports() {

        savedReportsList.replaceChildren();

        const loadingMessage = document.createElement('p');

        loadingMessage.className =
            'text-sm text-slate-400';

        loadingMessage.textContent =
            'Loading saved reports...';

        savedReportsList.appendChild(loadingMessage);

        try {

            const reports = await api.getAllReports();

            savedReportsList.replaceChildren();

            if (!Array.isArray(reports) || reports.length === 0) {

                const message = document.createElement('div');

                message.className =
                    'text-center py-6';

                const title = document.createElement('p');

                title.className =
                    'text-slate-400 text-sm';

                title.textContent =
                    'No saved reports yet.';

                const description = document.createElement('p');

                description.className =
                    'text-slate-500 text-xs mt-2';

                description.textContent =
                    'Your generated Excel reports will appear here.';

                message.append(title, description);

                savedReportsList.appendChild(message);

                return;

            }

            reports.forEach(report => {

                const card = document.createElement('div');

                card.className =
                    'rounded-xl border border-slate-700 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4';

                const details = document.createElement('div');

                const title = document.createElement('h3');

                title.className = 'font-bold text-sm';

                title.textContent =
                    String(report.projectTitle || 'Untitled Project');

                const info = document.createElement('p');

                info.className =
                    'text-xs text-slate-400 mt-2';

                info.textContent =
                    `Contract: ${report.contractNo || 'N/A'} | Date: ${report.testDate || 'N/A'}`;

                const results = document.createElement('p');

                results.className =
                    'text-xs text-cyan-400 mt-2';

                const dryDensity =
                    Number(report.dryDensity);

                const compaction =
                    Number(report.compaction);

                results.textContent =
                    `Dry Density: ${Number.isFinite(dryDensity) ? dryDensity.toFixed(3) : 'N/A'} | Compaction: ${Number.isFinite(compaction) ? compaction.toFixed(2) + '%' : 'N/A'}`;

                details.append(title, info, results);

                const actions = document.createElement('div');

                actions.className = 'flex gap-2';

                // Download button

                const downloadButton =
                    document.createElement('button');

                downloadButton.type = 'button';

                downloadButton.className =
                    'primary-btn text-xs px-3 py-2';

                downloadButton.textContent = 'Download';

                downloadButton.addEventListener(
                    'click',
                    async () => {

                        try {

                            const savedReport =
                                await api.getReport(report.id);

                            if (
                                !savedReport ||
                                !(savedReport.blob instanceof Blob)
                            ) {

                                alert('Report not found or invalid.');

                                return;

                            }

                            const url =
                                URL.createObjectURL(savedReport.blob);

                            const link =
                                document.createElement('a');

                            link.href = url;

                            link.download =
                                savedReport.fileName || 'FDTNexa_Report.xlsx';

                            document.body.appendChild(link);

                            link.click();

                            link.remove();

                            window.setTimeout(
                                () => URL.revokeObjectURL(url),
                                1000
                            );

                        } catch (error) {

                            console.error(error);

                            alert('Unable to download saved report.');

                        }

                    }
                );

                // Delete button

                const deleteButton =
                    document.createElement('button');

                deleteButton.type = 'button';

                deleteButton.className =
                    'rounded-lg border border-red-800 text-red-400 px-3 py-2 text-xs font-bold';

                deleteButton.textContent = 'Delete';

                deleteButton.addEventListener(
                    'click',
                    async () => {

                        if (!confirm('Delete this report permanently?')) {
                            return;
                        }

                        try {

                            await api.deleteReport(report.id);

                            await loadSavedReports();

                        } catch (error) {

                            console.error(error);

                            alert('Unable to delete report.');

                        }

                    }
                );

                actions.append(
                    downloadButton,
                    deleteButton
                );

                card.append(details, actions);

                savedReportsList.appendChild(card);

            });

        } catch (error) {

            console.error(
                'Unable to load saved reports:',
                error
            );

            savedReportsList.replaceChildren();

            const errorMessage =
                document.createElement('p');

            errorMessage.className =
                'text-sm text-red-400';

            errorMessage.textContent =
                'Unable to load saved reports.';

            savedReportsList.appendChild(errorMessage);

        }

    }

    // --------------------------------------------------
    // Check offline API availability
    // --------------------------------------------------

    if (
        !api ||
        typeof api.calculateFieldResults !== 'function' ||
        typeof api.generateFieldToolExcel !== 'function' ||
        typeof api.getAllReports !== 'function' ||
        typeof api.saveReport !== 'function' ||
        typeof api.getReport !== 'function' ||
        typeof api.deleteReport !== 'function'
    ) {

        calculationStatus.textContent =
            'Offline calculator could not load. Please refresh the page.';

        generateButton.disabled = true;

        return;

    }

    // Load saved reports.

    loadSavedReports();

    // --------------------------------------------------
    // Live engineering calculations
    // --------------------------------------------------

    function updateCalculation() {

        const data = getData();

        const hasEmptyField = fields.some(id => {

            return document.getElementById(id).value.trim() === '';

        });

        if (hasEmptyField) {

            currentResults = null;

            dryDensityElement.textContent = '-';

            compactionElement.textContent = '-';

            compactionElement.style.color = '';

            compactionStatus.textContent = '';

            calculationStatus.textContent =
                'Complete all measurement fields to calculate.';

            generateButton.disabled = true;

            return;

        }

        try {

            currentResults =
                api.calculateFieldResults(data);

        } catch (error) {

            console.error(error);

            currentResults = null;

            calculationStatus.textContent =
                'Unable to calculate. Please check your measurements.';

            generateButton.disabled = true;

            return;

        }

        if (!currentResults || !currentResults.valid) {

            currentResults = null;

            dryDensityElement.textContent = '-';

            compactionElement.textContent = '-';

            compactionElement.style.color = '';

            compactionStatus.textContent = '';

            calculationStatus.textContent =
                'Invalid measurements. Check A, B, D, F, H, J, P, M, N and O. N must be within plus or minus 2 of P.';

            generateButton.disabled = true;

            return;

        }

        dryDensityElement.textContent =
            Number(currentResults.dryDensity).toFixed(3);

        compactionElement.textContent =
            Number(currentResults.compaction).toFixed(2) + '%';

        // PASS / FAIL against specified compaction O.

        const specifiedCompaction =
            Number(data.O);

        const passed =
            currentResults.compaction >= specifiedCompaction;

        compactionElement.style.color =
            passed ? '#16a34a' : '#dc2626';

        compactionStatus.textContent =
            passed ? 'PASS' : 'FAIL';

        compactionStatus.style.color =
            passed ? '#16a34a' : '#dc2626';

        calculationStatus.textContent =
            'Calculation successful. Your measurements are valid.';

        generateButton.disabled = isGenerating;

    }

    // Update calculations when measurements change.

    fields.forEach(id => {

        document.getElementById(id).addEventListener(
            'input',
            updateCalculation
        );

    });

    // --------------------------------------------------
    // Logo validation
    // --------------------------------------------------

    logoInput.addEventListener('change', () => {

        generationStatus.textContent = '';

        const logo = logoInput.files[0];

        if (!logo) {
            return;
        }

        const allowedTypes = [
            'image/png',
            'image/jpeg'
        ];

        if (!allowedTypes.includes(logo.type)) {

            logoInput.value = '';

            generationStatus.textContent =
                'Invalid logo format. Please select a PNG or JPG image.';

            return;

        }

        const maxSize = 2 * 1024 * 1024;

        if (logo.size > maxSize) {

            logoInput.value = '';

            generationStatus.textContent =
                'Logo size must not exceed 2 MB.';

        }

    });

    // --------------------------------------------------
    // Generate Excel report
    // --------------------------------------------------

    form.addEventListener('submit', async event => {

        event.preventDefault();

        if (isGenerating) {
            return;
        }

        updateCalculation();

        if (!currentResults || !currentResults.valid) {
            return;
        }

        if (!form.reportValidity()) {
            return;
        }

        // Validate optional test number.

        const testNumberInput =
            document.getElementById('test_no');

        if (
            testNumberInput.value !== '' &&
            (
                !Number.isInteger(Number(testNumberInput.value)) ||
                Number(testNumberInput.value) < 1 ||
                Number(testNumberInput.value) > 5
            )
        ) {

            testNumberInput.setCustomValidity(
                'Test number must be between 1 and 5.'
            );

            testNumberInput.reportValidity();

            testNumberInput.setCustomValidity('');

            return;

        }

        const logo = logoInput.files[0] || null;

        if (logo) {

            if (
                !['image/png', 'image/jpeg'].includes(logo.type) ||
                logo.size > 2 * 1024 * 1024
            ) {

                generationStatus.textContent =
                    'Please select a valid PNG or JPG logo under 2 MB.';

                return;

            }

        }

        const data = {

            ...getData(),

            project_title:
                document.getElementById('project_title').value.trim(),

            contract_no:
                document.getElementById('contract_no').value.trim(),

            test_date:
                document.getElementById('test_date').value,

            rfi_no:
                document.getElementById('rfi_no').value.trim(),

            layer_ref:
                document.getElementById('layer_ref').value.trim(),

            location:
                document.getElementById('location').value.trim(),

            zone_identifier:
                document.getElementById('zone_identifier').value.trim(),

            zone_reference:
                document.getElementById('zone_reference').value.trim(),

            test_no:
                testNumberInput.value,

            logo: logo

        };

        isGenerating = true;

        generateButton.disabled = true;

        generateButton.textContent =
            'Generating Excel...';

        generationStatus.textContent =
            'Preparing your Excel workbook...';

        try {

            // 1. Generate the Excel workbook.

            const blob =
                await api.generateFieldToolExcel(data);

            if (!(blob instanceof Blob)) {

                throw new Error(
                    'Excel generation returned an invalid file.'
                );

            }

            const fileName =
                'FDTNexa_Field_Report_' +
                data.test_date.replaceAll('-', '') +
                '.xlsx';

            // 2. Save a copy locally.

            let savedLocally = false;

            try {

                await api.saveReport({

                    projectTitle: data.project_title,

                    contractNo: data.contract_no,

                    testDate: data.test_date,

                    dryDensity: currentResults.dryDensity,

                    compaction: currentResults.compaction,

                    fileName: fileName,

                    blob: blob

                });

                savedLocally = true;

            } catch (storageError) {

                console.error(
                    'Local report storage failed:',
                    storageError
                );

            }

            // 3. Download the Excel workbook.

            const url =
                URL.createObjectURL(blob);

            const link =
                document.createElement('a');

            link.href = url;

            link.download = fileName;

            document.body.appendChild(link);

            link.click();

            link.remove();

            window.setTimeout(
                () => URL.revokeObjectURL(url),
                1000
            );

            // 4. Show result.

            generationStatus.textContent = savedLocally
                ? 'Excel report generated and saved locally successfully.'
                : 'Excel downloaded successfully, but local storage failed.';

            if (savedLocally) {

                await loadSavedReports();

            }

        } catch (error) {

            console.error(
                'Excel generation failed:',
                error
            );

            generationStatus.textContent =
                error.message || 'Unable to generate Excel report.';

        } finally {

            isGenerating = false;

            generateButton.textContent =
                'Generate & Download Excel';

            updateCalculation();

        }

    });

});
</script>

</body>
</html>
