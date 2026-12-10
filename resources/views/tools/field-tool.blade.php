
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FDTNexa - Field Tool</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
</head>

<body class="bg-gray-50 font-sans text-gray-800 antialiased pb-12"
      x-data="fieldTool()"
      x-init="calculate()">

    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2"
                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z">
                    </path>
                </svg>
                <span class="text-lg font-bold tracking-tight text-gray-900">
                    Field Tool
                </span>
            </div>

            <div class="text-xs font-medium text-gray-500 hidden sm:block">
                {{ Auth::user()->name }}
            </div>
        </div>
    </nav>

    <!-- Live Calculator -->
    <div class="sticky top-14 z-10 bg-gray-900 border-b border-gray-800 shadow-md">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between gap-4">

            <div class="flex items-center gap-5 sm:gap-8">

                <div>
                    <p class="text-[10px] sm:text-xs text-gray-400 uppercase tracking-wider font-bold">
                        Dry Density (Q)
                    </p>
                    <div class="text-lg sm:text-xl font-bold font-mono text-white leading-none mt-1">
                        <span x-text="Q !== null ? Q.toFixed(3) : '—'"></span>
                        <span class="text-xs text-gray-500">g/cm³</span>
                    </div>
                </div>

                <div>
                    <p class="text-[10px] sm:text-xs text-gray-400 uppercase tracking-wider font-bold">
                        Compaction
                    </p>
                    <div class="text-lg sm:text-xl font-extrabold font-mono leading-none mt-1"
                         :class="compaction !== null
                            ? (compaction >= 95 ? 'text-green-400' : 'text-red-400')
                            : 'text-gray-400'">
                        <span x-text="compaction !== null ? compaction.toFixed(1) : '—'"></span>
                        <span class="text-xs">%</span>
                    </div>
                </div>
            </div>

            <div class="inline-flex items-center px-3 py-1 rounded text-[10px] sm:text-xs font-bold border"
                 :class="compaction === null
                    ? 'bg-gray-800 text-gray-400 border-gray-700'
                    : (compaction >= 95
                        ? 'bg-green-900/50 text-green-400 border-green-800'
                        : 'bg-red-900/50 text-red-400 border-red-800')">

                <span x-text="compaction === null ? 'WAITING' : (compaction >= 95 ? 'PASS' : 'FAIL')"></span>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-3 sm:px-6 lg:px-8 mt-4">

        <!-- Trial Notice -->
        @if($is_trial)
            <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border-l-4 border-amber-500 text-amber-800 p-3 mb-4 rounded-r-lg shadow-sm flex flex-col sm:flex-row items-center justify-between gap-3">

                <div class="flex items-center space-x-3">
                    <svg class="w-5 h-5 text-amber-500" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>

                    <div>
                        <p class="font-bold text-sm">Free Trial Active</p>
                        <p class="text-xs opacity-90">
                            You have
                            <span class="font-bold">{{ $days_left }}</span>
                            days left.
                        </p>
                    </div>
                </div>

                <form action="{{ route('buy.field.tool') }}" method="POST"
                      class="w-full sm:w-auto">
                    @csrf
                    <button type="submit"
                            class="bg-amber-500 hover:bg-amber-600 text-white font-semibold py-1 px-3 rounded shadow transition text-xs w-full sm:w-auto">
                        Subscribe for $3/month
                    </button>
                </form>
            </div>
        @endif

        <!-- Main Form -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">

            <div class="bg-blue-600 px-4 py-3 border-b border-blue-700">
                <h1 class="text-lg font-bold text-white">
                    Sand-Cone Method Data Entry
                </h1>
                <p class="text-xs text-blue-100 mt-1">
                    Enter project information and all nine engineering measurements.
                </p>
            </div>

            <form action="{{ route('field-tool.generate') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="p-4 sm:p-6 lg:p-8">

                @csrf

                <!-- Validation Errors -->
                @if($errors->any())
                    <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700">
                        <p class="font-bold text-sm mb-2">
                            Please correct the following:
                        </p>
                        <ul class="list-disc pl-5 text-sm space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- 1. Project Information -->
                <div class="mb-7">
                    <h2 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3 border-b pb-2">
                        1. Project and Test Information
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Project Title
                            </label>
                            <input type="text"
                                   name="project_title"
                                   x-model="project_title"
                                   maxlength="255"
                                   placeholder="Enter project title"
                                   class="w-full border border-gray-300 p-2 sm:p-3 rounded-lg focus:ring-blue-500 focus:border-blue-500 shadow-sm text-sm"
                                   required>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Contract Number
                            </label>
                            <input type="text"
                                   name="contract_no"
                                   x-model="contract_no"
                                   maxlength="255"
                                   placeholder="Enter contract number"
                                   class="w-full border border-gray-300 p-2 sm:p-3 rounded-lg focus:ring-blue-500 focus:border-blue-500 shadow-sm text-sm"
                                   required>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Test Date
                            </label>
                            <input type="date"
                                   name="test_date"
                                   x-model="test_date"
                                   class="w-full border border-gray-300 p-2 sm:p-3 rounded-lg focus:ring-blue-500 focus:border-blue-500 shadow-sm text-sm"
                                   required>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                RFI Number
                            </label>
                            <input type="text"
                                   name="rfi_no"
                                   x-model="rfi_no"
                                   maxlength="255"
                                   placeholder="Enter RFI number"
                                   class="w-full border border-gray-300 p-2 sm:p-3 rounded-lg focus:ring-blue-500 focus:border-blue-500 shadow-sm text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Layer Reference
                            </label>
                            <input type="text"
                                   name="layer_ref"
                                   x-model="layer_ref"
                                   maxlength="255"
                                   placeholder="Enter layer reference"
                                   class="w-full border border-gray-300 p-2 sm:p-3 rounded-lg focus:ring-blue-500 focus:border-blue-500 shadow-sm text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Location
                            </label>
                            <input type="text"
                                   name="location"
                                   x-model="location"
                                   maxlength="255"
                                   placeholder="Enter test location"
                                   class="w-full border border-gray-300 p-2 sm:p-3 rounded-lg focus:ring-blue-500 focus:border-blue-500 shadow-sm text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Test Number (1–5)
                            </label>
                            <input type="number"
                                   name="test_no"
                                   x-model.number="test_no"
                                   min="1"
                                   max="5"
                                   step="1"
                                   class="w-full border border-gray-300 p-2 sm:p-3 rounded-lg focus:ring-blue-500 focus:border-blue-500 shadow-sm text-sm"
                                   required>
                            <p class="text-[10px] text-gray-500 mt-1">
                                Select which Excel test column to populate.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 2. Logo -->
                <div class="mb-7">
                    <h2 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3 border-b pb-2">
                        2. Header Customization
                    </h2>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Company Banner Logo (Optional)
                        </label>
                        <input type="file"
                               name="logo"
                               accept="image/jpeg,image/png,image/jpg"
                               class="w-full text-xs border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 p-2 bg-gray-50">

                        <p class="text-[10px] text-gray-500 mt-1">
                            Recommended size: Wide banner (760 × 100). Maximum file size: 2 MB.
                        </p>
                    </div>
                </div>

                <!-- 3. Engineering Measurements -->
                <div class="mb-7">
                    <h2 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3 border-b pb-2">
                        3. Field Measurements
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">

                        <!-- A -->
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Sand Before (A)
                            </label>
                            <input type="number" step="any" name="A"
                                   x-model.number="A" @input="calculate"
                                   class="measurement-input" required>
                        </div>

                        <!-- B -->
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Sand After (B)
                            </label>
                            <input type="number" step="any" name="B"
                                   x-model.number="B" @input="calculate"
                                   class="measurement-input" required>
                        </div>

                        <!-- D -->
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Weight of Sand in Cone (D)
                            </label>
                            <input type="number" step="any" name="D"
                                   x-model.number="D" @input="calculate"
                                   class="measurement-input" required>
                        </div>

                        <!-- F -->
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Unit Weight of Sand (F)
                            </label>
                            <input type="number" step="any" name="F"
                                   x-model.number="F" @input="calculate"
                                   class="measurement-input" required>
                        </div>

                        <!-- H -->
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Wet Soil Weight (H)
                            </label>
                            <input type="number" step="any" name="H"
                                   x-model.number="H" @input="calculate"
                                   class="measurement-input" required>
                        </div>

                        <!-- J -->
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Weight of Container (J)
                            </label>
                            <input type="number" step="any" name="J"
                                   x-model.number="J" @input="calculate"
                                   class="measurement-input" required>
                        </div>

                        <!-- P -->
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Moisture Content (P) %
                            </label>
                            <input type="number" step="any" name="P"
                                   x-model.number="P" @input="calculate"
                                   class="measurement-input" required>
                        </div>
                    </div>
                </div>

                <!-- 4. Proctor Reference -->
                <div class="mb-7">
                    <h2 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3 border-b pb-2">
                        4. Reference Proctor Data
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Maximum Dry Density (M)
                            </label>
                            <input type="number" step="any" name="M"
                                   x-model.number="M" @input="calculate"
                                   class="measurement-input" required>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Optimum Moisture Content (N) %
                            </label>
                            <input type="number" step="any" name="N"
                                   x-model.number="N" @input="calculate"
                                   class="measurement-input" required>
                        </div>
                    </div>
                </div>

                <!-- Calculation Status -->
                <div class="mb-6 p-4 rounded-lg border"
                     :class="calculationValid
                        ? 'bg-blue-50 border-blue-200'
                        : 'bg-gray-50 border-gray-200'">

                    <h3 class="text-sm font-bold text-gray-800 mb-2">
                        Live Calculation Status
                    </h3>

                    <template x-if="!calculationValid">
                        <p class="text-xs text-gray-600">
                            Enter all nine measurements using valid values to calculate dry density and compaction.
                        </p>
                    </template>

                    <template x-if="calculationValid">
                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div>
                                <span class="text-gray-500 text-xs">Dry Density (Q)</span>
                                <p class="font-bold font-mono text-blue-700"
                                   x-text="Q.toFixed(4)"></p>
                            </div>

                            <div>
                                <span class="text-gray-500 text-xs">Compaction</span>
                                <p class="font-bold font-mono text-blue-700"
                                   x-text="compaction.toFixed(2) + '%'"></p>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Submit -->
                <div class="mt-8 pt-4 border-t border-gray-100">
                    <button type="submit"
                            class="w-full flex justify-center items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl shadow-md hover:shadow-lg transition duration-200 text-base">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4">
                            </path>
                        </svg>

                        <span>Generate & Download Excel</span>
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- Input Styling -->
    <style>
        .measurement-input {
            width: 100%;
            border: 1px solid #d1d5db;
            padding: 0.75rem;
            border-radius: 0.5rem;
            background: white;
            font-family: monospace;
            font-size: 1rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .measurement-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.15);
        }
    </style>

    <!-- Live Calculation Logic -->
    <script>
        function fieldTool() {
            return {
                // Project and test information
                project_title: @js(old('project_title', '')),
                contract_no: @js(old('contract_no', '')),
                test_date: @js(old('test_date', now()->format('Y-m-d'))),
                rfi_no: @js(old('rfi_no', '')),
                layer_ref: @js(old('layer_ref', '')),
                location: @js(old('location', '')),
                test_no: @js((int) old('test_no', 1)),

                // Nine user-entered engineering measurements
                A: @js(old('A')),
                B: @js(old('B')),
                D: @js(old('D')),
                F: @js(old('F')),
                H: @js(old('H')),
                J: @js(old('J')),
                P: @js(old('P')),
                M: @js(old('M')),
                N: @js(old('N')),

                // Calculated results
                Q: null,
                compaction: null,
                calculationValid: false,

                hasValue(value) {
                    return value !== null &&
                           value !== '' &&
                           value !== undefined &&
                           Number.isFinite(Number(value));
                },

                calculate() {
                    this.calculationValid = false;
                    this.Q = null;
                    this.compaction = null;

                    const fields = [
                        this.A, this.B, this.D,
                        this.F, this.H, this.J,
                        this.P, this.M, this.N
                    ];

                    // All nine measurements must be entered and finite.
                    if (!fields.every(value => this.hasValue(value))) {
                        return;
                    }

                    const A = Number(this.A);
                    const B = Number(this.B);
                    const D = Number(this.D);
                    const F = Number(this.F);
                    const H = Number(this.H);
                    const J = Number(this.J);
                    const P = Number(this.P);
                    const M = Number(this.M);
                    const N = Number(this.N);

                    // Engineering validation rules.
                    if (
                        A <= B ||
                        D < 0 ||
                        F <= 0 ||
                        H <= J ||
                        J < 0 ||
                        P < 0 ||
                        M <= 0
                    ) {
                        return;
                    }

                    // Preserve the established engineering formulas.
                    const C = A - B;
                    const E = C - D;
                    const G = E / F;
                    const K = H - J;
                    const L = K / G;

                    // G must be positive to avoid invalid calculations.
                    if (!Number.isFinite(G) || G <= 0) {
                        return;
                    }

                    const Q = (L / (P + 100)) * 100;
                    const compaction = (Q / M) * 100;

                    if (
                        !Number.isFinite(Q) ||
                        !Number.isFinite(compaction)
                    ) {
                        return;
                    }

                    this.Q = Q;
                    this.compaction = compaction;
                    this.calculationValid = true;
                }
            };
        }
    </script>

</body>
</html>
