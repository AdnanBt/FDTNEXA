
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
<title>FDTNexa Pricing | Engineering Software Plans</title>

<meta name="description" content="Explore FDTNexa pricing plans for field density testing and bulk Excel report generation. Choose practical engineering tools for your reporting workflow.">

<link rel="canonical" href="https://fdtnexa.dreamsforgestudio.com/pricing">

<meta property="og:type" content="website">
<meta property="og:title" content="FDTNexa Pricing | Engineering Software Plans">
<meta property="og:description" content="Explore FDTNexa plans for field density testing and efficient bulk Excel report generation.">
<meta property="og:url" content="https://fdtnexa.dreamsforgestudio.com/pricing">
<meta property="og:site_name" content="FDTNexa Engineering Software">
<meta property="og:image" content="https://fdtnexa.dreamsforgestudio.com/images/fdtnexa-web-logo.png">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="FDTNexa Pricing | Engineering Software Plans">
<meta name="twitter:description" content="Explore FDTNexa plans for field testing and engineering report generation.">
<meta name="twitter:image" content="https://fdtnexa.dreamsforgestudio.com/images/fdtnexa-web-logo.png">

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: #0B1220;
            color: #E5E7EB;
            font-family: Arial, sans-serif;
        }
        .plan-card {
            background: #111C2E;
            border: 1px solid #26364D;
        }
        .cyan {
            color: #22D3EE;
        }
        .cyan-button {
            background: #0891B2;
            transition: .2s;
        }
        .cyan-button:hover {
            background: #0E7490;
        }
    </style>
</head>

<body class="min-h-screen">


<header class="border-b border-gray-800">
    <div class="max-w-6xl mx-auto px-6 py-5 flex flex-wrap justify-between items-center gap-4">

        <a href="{{ url('/') }}" class="text-2xl font-bold tracking-wide">
            <span class="cyan">FDT</span>Nexa
        </a>

        <div class="flex items-center gap-4 text-sm">
            @auth
                <a href="{{ route('dashboard') }}"
                   class="text-gray-300 hover:text-cyan-400">
                    Dashboard
                </a>

                <span class="text-gray-500">
                    {{ auth()->user()->name }}
                </span>
            @else
                <a href="{{ route('login') }}"
                   class="text-gray-300 hover:text-cyan-400">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="text-gray-300 hover:text-cyan-400">
                    Register
                </a>
            @endauth
        </div>

    </div>
</header>


    <main class="max-w-6xl mx-auto px-6 py-14">

        <div class="text-center mb-12">
            <p class="cyan uppercase tracking-[.25em] text-sm font-semibold mb-3">
                Simple and transparent pricing
            </p>

            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
                Choose Your FDTNexa Tool
            </h1>

            <p class="text-gray-400 max-w-2xl mx-auto">
                Get access to engineering tools designed to make field testing
                and soil layer report generation easier.
            </p>
        </div>

        @if(session('error'))
            <div class="max-w-3xl mx-auto mb-8 p-4 rounded-lg border border-red-500/40 bg-red-500/10 text-red-300">
                {{ session('error') }}
            </div>
        @endif

        @if(session('info'))
            <div class="max-w-3xl mx-auto mb-8 p-4 rounded-lg border border-cyan-500/40 bg-cyan-500/10 text-cyan-200">
                {{ session('info') }}
            </div>
        @endif

        @if(session('success'))
            <div class="max-w-3xl mx-auto mb-8 p-4 rounded-lg border border-green-500/40 bg-green-500/10 text-green-300">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            <!-- Tool 1 -->
            <section class="plan-card rounded-2xl p-8 flex flex-col">
                <div class="mb-6">
                    <span class="text-xs uppercase tracking-widest cyan font-bold">
                        Tool 1
                    </span>

                    <h2 class="text-2xl font-bold text-white mt-3">
                        Field Checklist Tool
                    </h2>

                    <p class="text-gray-400 mt-3">
                        Generate field density test checklist Excel reports
                        with project details, calculations and logo support.
                    </p>
                </div>

                <div class="mb-6">
                    <span class="text-5xl font-bold text-white">$3</span>
                    <span class="text-gray-400">/ month</span>
                </div>

                <div class="border-y border-slate-700 py-5 mb-6">
                    <p class="text-sm text-gray-300 mb-3 font-semibold">
                        Included features
                    </p>

                    <ul class="space-y-3 text-sm text-gray-300">
                        <li>✓ Field density test calculations</li>
                        <li>✓ Excel report generation</li>
                        <li>✓ Project and contract information</li>
                        <li>✓ Custom company logo</li>
                        <li>✓ Seven-day free trial for eligible new users</li>
                    </ul>
                </div>

                <div class="mt-auto">
                    <form action="{{ route('buy.field.tool') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="cyan-button w-full rounded-lg py-3 font-semibold text-white">
                            Subscribe — $3/month
                        </button>
                    </form>

                    <p class="text-xs text-gray-500 text-center mt-3">
                        The seven-day trial is managed by FDTNexa.
                        Existing trial dates are not reset.
                    </p>
                </div>
            </section>

            <!-- Tool 2 -->
            <section class="plan-card rounded-2xl p-8 flex flex-col">
                <div class="mb-6">
                    <span class="text-xs uppercase tracking-widest cyan font-bold">
                        Tool 2
                    </span>

                    <h2 class="text-2xl font-bold text-white mt-3">
                        Bulk Excel Generator
                    </h2>

                    <p class="text-gray-400 mt-3">
                        Generate multiple soil layer sheets from a master
                        Excel template with automated values and dates.
                    </p>
                </div>

                <div class="border-y border-slate-700 py-5 mb-6">
                    <p class="text-sm text-gray-300 mb-3 font-semibold">
                        Included features
                    </p>

                    <ul class="space-y-3 text-sm text-gray-300">
                        <li>✓ Generate 2–30 layers</li>
                        <li>✓ Automated compaction values</li>
                        <li>✓ Automated moisture values</li>
                        <li>✓ Custom dates</li>
                        <li>✓ Optional Friday skipping</li>
                        <li>✓ Download generated Excel workbook</li>
                    </ul>
                </div>

                <div class="space-y-4 mt-auto">

                    <div class="bg-[#0B1220] rounded-lg p-4 border border-slate-700">
                        <div class="flex justify-between items-center mb-3">
                            <div>
                                <p class="font-semibold text-white">Monthly</p>
                                <p class="text-sm text-gray-400">Billed monthly</p>
                            </div>
                            <p class="text-2xl font-bold text-white">$5<span class="text-sm text-gray-400">/mo</span></p>
                        </div>

                        <form action="{{ route('subscribe.monthly') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="cyan-button w-full rounded-lg py-2.5 font-semibold text-white">
                                Subscribe Monthly
                            </button>
                        </form>
                    </div>

                    <div class="bg-[#0B1220] rounded-lg p-4 border border-cyan-700">
                        <div class="flex justify-between items-center mb-3">
                            <div>
                                <p class="font-semibold text-white">Yearly</p>
                                <p class="text-sm text-gray-400">Billed annually</p>
                            </div>
                            <p class="text-2xl font-bold text-white">$60<span class="text-sm text-gray-400">/yr</span></p>
                        </div>

                        <form action="{{ route('subscribe.yearly') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full rounded-lg py-2.5 font-semibold text-white bg-slate-700 hover:bg-slate-600 transition">
                                Subscribe Yearly
                            </button>
                        </form>
                    </div>

                </div>
            </section>

        </div>

        <div class="text-center mt-12 text-sm text-gray-500">
            <p>Secure subscription checkout powered by Stripe.</p>
            <p class="mt-2">Product of DreamForge Studio</p>
        </div>

    </main>

</body>
</html>
