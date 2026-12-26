
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

 <title>FDTNexa | Field Density Test & Engineering Software</title>
<meta name="description" content="Simplify field density testing with FDTNexa. Prepare engineering test reports and generate bulk Excel reports efficiently with practical tools for field professionals.">
<link rel="canonical" href="https://fdtnexa.dreamsforgestudio.com/">

<meta property="og:type" content="website">
<meta property="og:title" content="FDTNexa | Field Density Test & Engineering Software">
<meta property="og:description" content="Simplify field density testing with FDTNexa. Prepare engineering test reports and generate bulk Excel reports efficiently.">
<meta property="og:url" content="https://fdtnexa.dreamsforgestudio.com/">
<meta property="og:site_name" content="FDTNexa Engineering Software">
<meta property="og:image" content="https://fdtnexa.dreamsforgestudio.com/images/fdtnexa-web-logo.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="FDTNexa | Field Density Test & Engineering Software">
<meta name="twitter:description" content="Practical engineering tools for field testing and efficient Excel reporting.">
<meta name="twitter:image" content="https://fdtnexa.dreamsforgestudio.com/images/fdtnexa-web-logo.png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --bg: #0B1220;
            --panel: #111C2E;
            --panel2: #16243A;
            --cyan: #22C7E8;
            --teal: #20C9B0;
            --text: #F4F8FC;
            --muted: #A4B3C7;
            --border: rgba(148, 174, 204, .16);
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: Inter, ui-sans-serif, system-ui, sans-serif;
            line-height: 1.6;
        }

        a { text-decoration: none; color: inherit; }

        .container {
            width: min(1120px, calc(100% - 40px));
            margin: auto;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 20;
            background: rgba(11, 18, 32, .92);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
        }

        .nav-inner {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 22px;
            font-weight: 850;
            letter-spacing: -.8px;
        }

        .brand-logo {
    width: 44px;
    height: 44px;
    object-fit: contain;
    flex-shrink: 0;
}

.brand span:last-child {
    color: var(--text);
}
        .brand span:last-child {
            color: var(--cyan);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 27px;
            color: var(--muted);
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a:hover { color: white; }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 19px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 750;
            transition: .2s ease;
            cursor: pointer;
        }

        .btn-primary {
            color: #061421;
            background: linear-gradient(120deg, var(--cyan), var(--teal));
            box-shadow: 0 8px 25px rgba(34, 199, 232, .15);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(34, 199, 232, .25);
        }

        .btn-outline {
            border: 1px solid var(--border);
            color: var(--text);
        }

        .btn-outline:hover {
            border-color: var(--cyan);
            color: var(--cyan);
        }

        .hero {
            position: relative;
            overflow: hidden;
            padding: 105px 0 95px;
            background:
                radial-gradient(ellipse at 80% 35%, rgba(34, 199, 232, .13), transparent 38%),
                radial-gradient(ellipse at 15% 80%, rgba(32, 201, 176, .08), transparent 35%);
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            align-items: center;
            gap: 65px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 12px;
            border: 1px solid rgba(34, 199, 232, .25);
            border-radius: 50px;
            color: var(--cyan);
            background: rgba(34, 199, 232, .07);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--teal);
        }

        h1 {
            margin: 23px 0 20px;
            max-width: 680px;
            font-size: clamp(42px, 5.4vw, 68px);
            line-height: 1.08;
            letter-spacing: -2.7px;
            font-weight: 900;
        }

        .gradient-text {
            color: var(--cyan);
            background: linear-gradient(100deg, var(--cyan), var(--teal));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-copy {
            max-width: 560px;
            color: var(--muted);
            font-size: 17px;
            line-height: 1.85;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }

        .hero-note {
            margin-top: 19px;
            color: #8FA2B9;
            font-size: 13px;
        }

        .preview {
            position: relative;
            padding: 18px;
            border: 1px solid rgba(34, 199, 232, .22);
            border-radius: 20px;
            background: linear-gradient(145deg, #17283E, #0E192A);
            box-shadow: 0 30px 80px rgba(0, 0, 0, .35);
            transform: rotate(1deg);
        }

        .preview-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 4px 3px 16px;
            border-bottom: 1px solid var(--border);
        }

        .preview-title {
            font-weight: 800;
            font-size: 14px;
        }

        .preview-status {
            color: var(--teal);
            font-size: 11px;
            font-weight: 800;
        }

        .preview-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin: 17px 0;
        }

        .preview-stat {
            padding: 16px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: rgba(255, 255, 255, .025);
        }

        .preview-stat small {
            display: block;
            color: var(--muted);
            font-size: 11px;
        }

        .preview-stat strong {
            display: block;
            margin-top: 7px;
            font-size: 24px;
        }

        .preview-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 13px;
            margin-top: 9px;
            border-radius: 9px;
            background: rgba(255, 255, 255, .035);
            font-size: 12px;
        }

        .preview-row span:last-child {
            color: var(--teal);
            font-weight: 800;
        }

        .section {
            padding: 90px 0;
        }

        .section-heading {
            max-width: 670px;
            margin: 0 auto 45px;
            text-align: center;
        }

        .section-heading h2 {
            margin: 13px 0;
            font-size: clamp(30px, 4vw, 43px);
            line-height: 1.2;
            letter-spacing: -1.5px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 15px;
        }

        .tools-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .tool-card {
            padding: 30px;
            border: 1px solid var(--border);
            border-radius: 17px;
            background: linear-gradient(145deg, var(--panel), #0E1929);
            transition: .25s ease;
        }

        .tool-card:hover {
            transform: translateY(-5px);
            border-color: rgba(34, 199, 232, .45);
        }

        .tool-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            color: var(--cyan);
            background: rgba(34, 199, 232, .10);
            font-size: 25px;
        }

        .tool-card h3 {
            margin: 21px 0 9px;
            font-size: 22px;
        }

        .tool-card p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        .tool-card ul {
            padding: 0;
            margin: 20px 0 24px;
            list-style: none;
        }

        .tool-card li {
            margin: 10px 0;
            color: #D4DFEB;
            font-size: 13px;
        }

        .tool-card li::before {
            content: "✓";
            margin-right: 10px;
            color: var(--teal);
            font-weight: 900;
        }

        .how-section {
            background: #0E1929;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .step {
            padding: 25px;
            border: 1px solid var(--border);
            border-radius: 15px;
            background: rgba(255, 255, 255, .02);
        }

        .step-number {
            color: var(--cyan);
            font-size: 13px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .step h3 {
            margin: 13px 0 8px;
            font-size: 19px;
        }

        .step p {
            color: var(--muted);
            font-size: 14px;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .price-card {
            padding: 27px;
            border: 1px solid var(--border);
            border-radius: 16px;
            background: var(--panel);
        }

        .price-card.featured {
            border-color: var(--cyan);
            box-shadow: 0 0 35px rgba(34, 199, 232, .09);
        }

        .price-card h3 {
            font-size: 18px;
        }

        .price {
            margin: 17px 0 5px;
            font-size: 37px;
            font-weight: 900;
            letter-spacing: -1px;
        }

        .price small {
            color: var(--muted);
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0;
        }

        .price-description {
            min-height: 43px;
            color: var(--muted);
            font-size: 13px;
        }

        .price-card ul {
            min-height: 120px;
            padding: 0;
            margin: 20px 0;
            list-style: none;
        }

        .price-card li {
            margin: 10px 0;
            color: #D5E0EC;
            font-size: 13px;
        }

        .price-card li::before {
            content: "✓";
            color: var(--teal);
            margin-right: 9px;
        }

        .price-card .btn { width: 100%; }

        .cta {
            padding: 65px 25px;
            text-align: center;
            border: 1px solid rgba(34, 199, 232, .22);
            border-radius: 22px;
            background:
                radial-gradient(ellipse at 50% 100%, rgba(32, 201, 176, .12), transparent 60%),
                #111F32;
        }

        .cta h2 {
            margin: 0 0 13px;
            font-size: clamp(29px, 4vw, 42px);
            letter-spacing: -1.5px;
        }

        .cta p {
            margin: 0 auto 25px;
            max-width: 570px;
            color: var(--muted);
        }

        footer {
            margin-top: 90px;
            padding: 35px 0;
            border-top: 1px solid var(--border);
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .footer-copy {
            color: #8193A9;
            font-size: 12px;
        }

        .footer-links {
            display: flex;
            gap: 20px;
            color: var(--muted);
            font-size: 13px;
        }

        .footer-links a:hover { color: var(--cyan); }

        @media (max-width: 850px) {
            .nav-links { display: none; }
            .hero-grid { grid-template-columns: 1fr; gap: 45px; }
            .preview { max-width: 570px; width: 100%; margin: auto; }
            .pricing-grid { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 600px) {
            .container { width: min(100% - 30px, 1120px); }
            .nav-inner { min-height: 67px; }
            .brand { font-size: 19px; }
            .nav-actions { gap: 7px; }
            .nav-actions .btn { padding: 10px 12px; font-size: 12px; }
            .hero { padding: 72px 0 65px; }
            h1 { letter-spacing: -1.8px; }
            .hero-copy { font-size: 15px; }
            .section { padding: 65px 0; }
            .tools-grid, .steps, .pricing-grid { grid-template-columns: 1fr; }
            .tool-card { padding: 24px; }
            .price-card ul { min-height: auto; }
            footer { margin-top: 60px; }
        }
    </style>
</head>

<body>

<header class="navbar">
    <div class="container nav-inner">
        <a href="{{ url('/') }}" class="brand">
    <img
        src="{{ asset('images/fdtnexa-logo.png') }}"
        alt="FDTNexa"
        class="brand-logo"
    >
    <span>FDTNexa</span>
</a>

        <nav class="nav-links">
            <a href="#tools">Tools</a>
            <a href="#how-it-works">How it works</a>
            <a href="#pricing">Pricing</a>
        </nav>

        <div class="nav-actions">
            @if (Route::has('login'))
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-outline">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline">
                        Login
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary">
                            Get Started
                        </a>
                    @endif
                @endauth
            @endif
        </div>
    </div>
</header>

<main>

    <section class="hero">
        <div class="container hero-grid">
            <div>
                <div class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    Engineering productivity software
                </div>

                <h1>
                    Smarter field testing.
                    <span class="gradient-text">Simpler reporting.</span>
                </h1>

                <p class="hero-copy">
                    FDTNexa brings practical engineering tools into one workspace.
                    Prepare Field Density Test reports and generate multiple Excel
                    sheets with a more efficient workflow.
                </p>

                <div class="hero-actions">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">
                            Open Dashboard →
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary">
                            Start Your 7-Day Trial →
                        </a>
                        <a href="#tools" class="btn btn-outline">
                            Explore Tools
                        </a>
                    @endauth
                </div>

                <p class="hero-note">
                    Field Tool includes a 7-day free trial for eligible new users.
                </p>
            </div>

            <div class="preview">
                <div class="preview-top">
                    <span class="preview-title">FDTNexa Workspace</span>
                    <span class="preview-status">● ENGINEERING TOOLS</span>
                </div>

                <div class="preview-stats">
                    <div class="preview-stat">
                        <small>Field Tool</small>
                        <strong>FDT</strong>
                        <small>Report generation</small>
                    </div>
                    <div class="preview-stat">
                        <small>Bulk Generator</small>
                        <strong>30</strong>
                        <small>Maximum layers per file</small>
                    </div>
                </div>

                <div class="preview-row">
                    <span>Field Density Test</span>
                    <span>Excel report</span>
                </div>
                <div class="preview-row">
                    <span>Bulk Soil Layers</span>
                    <span>2–30 layers</span>
                </div>
                <div class="preview-row">
                    <span>Report workflow</span>
                    <span>Ready</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="tools">
        <div class="container">
            <div class="section-heading">
                <div class="eyebrow">Our tools</div>
                <h2>Engineering tools built for your workflow</h2>
                <p>
                    Two focused tools designed to help with Field Density Testing
                    and Excel report generation.
                </p>
            </div>

            <div class="tools-grid">
                <article class="tool-card">
                    <div class="tool-icon">▤</div>
                    <h3>Field Tool</h3>
                    <p>
                        Prepare Field Density Test calculations and generate
                        structured Excel reports using your project information.
                    </p>
                    <ul>
                        <li>Field Density Test calculations</li>
                        <li>Excel report generation</li>
                        <li>Project details and company logo</li>
                        <li>Offline calculator workspace</li>
                    </ul>
                    <a href="#pricing" class="btn btn-outline">
                        Explore Field Tool →
                    </a>
                </article>

                <article class="tool-card">
                    <div class="tool-icon">▦</div>
                    <h3>Bulk Generator</h3>
                    <p>
                        Generate Excel workbooks containing multiple soil-layer
                        reports through one streamlined process.
                    </p>
                    <ul>
                        <li>Generate 2–30 layers</li>
                        <li>Custom report dates</li>
                        <li>Option to skip Fridays</li>
                        <li>Excel workbook output</li>
                    </ul>
                    <a href="#pricing" class="btn btn-outline">
                        Explore Bulk Generator →
                    </a>
                </article>
            </div>
        </div>
    </section>

    <section class="section how-section" id="how-it-works">
        <div class="container">
            <div class="section-heading">
                <div class="eyebrow">Simple workflow</div>
                <h2>Get started in three steps</h2>
                <p>
                    Create your account, choose the tool you need, and start
                    preparing your engineering reports.
                </p>
            </div>

            <div class="steps">
                <article class="step">
                    <div class="step-number">STEP 01</div>
                    <h3>Create an account</h3>
                    <p>
                        Register for FDTNexa and access your personal dashboard.
                    </p>
                </article>

                <article class="step">
                    <div class="step-number">STEP 02</div>
                    <h3>Choose your tool</h3>
                    <p>
                        Select Field Tool or Bulk Generator according to your
                        subscription and reporting needs.
                    </p>
                </article>

                <article class="step">
                    <div class="step-number">STEP 03</div>
                    <h3>Generate your reports</h3>
                    <p>
                        Enter your data and generate your Excel workbook.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <section class="section" id="pricing">
        <div class="container">
            <div class="section-heading">
                <div class="eyebrow">Simple pricing</div>
                <h2>Choose the tools you need</h2>
                <p>
                    Separate subscriptions give you access to the individual
                    engineering tools you choose.
                </p>
            </div>

            <div class="pricing-grid">
                <article class="price-card featured">
                    <h3>Field Tool</h3>
                    <div class="price">$3 <small>/ month</small></div>
                    <p class="price-description">
                        Field Density Test calculations and Excel reports.
                    </p>
                    <ul>
                        <li>7-day free trial for eligible new users</li>
                        <li>Field report generation</li>
                        <li>Project details and logo</li>
                        <li>Offline calculator workspace</li>
                    </ul>
                    <a href="{{ route('register') }}" class="btn btn-primary">
                        Get Started
                    </a>
                </article>

                <article class="price-card">
                    <h3>Bulk Generator Monthly</h3>
                    <div class="price">$5 <small>/ month</small></div>
                    <p class="price-description">
                        Generate multiple soil-layer reports.
                    </p>
                    <ul>
                        <li>2–30 layers per workbook</li>
                        <li>Custom report dates</li>
                        <li>Excel workbook generation</li>
                        <li>Monthly subscription</li>
                    </ul>
                    <a href="{{ route('register') }}" class="btn btn-outline">
                        Get Started
                    </a>
                </article>

                <article class="price-card">
                    <h3>Bulk Generator Yearly</h3>
                    <div class="price">$60 <small>/ year</small></div>
                    <p class="price-description">
                        Annual access to Bulk Generator.
                    </p>
                    <ul>
                        <li>2–30 layers per workbook</li>
                        <li>Custom report dates</li>
                        <li>Excel workbook generation</li>
                        <li>Annual subscription</li>
                    </ul>
                    <a href="{{ route('register') }}" class="btn btn-outline">
                        Get Started
                    </a>
                </article>
            </div>
        </div>
    </section>

    <section class="container">
        <div class="cta">
            <h2>Make your reporting workflow simpler.</h2>
            <p>
                Create your FDTNexa account and explore tools designed for
                engineering field and reporting work.
            </p>

            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                    Go to Dashboard →
                </a>
            @else
                <a href="{{ route('register') }}" class="btn btn-primary">
                    Create Your Account →
                </a>
            @endauth
        </div>
    </section>

</main>


<footer>
    <div class="container footer-inner">
        <div>
            <a href="{{ url('/') }}" class="brand">
                <img
                    src="{{ asset('images/fdtnexa-logo.png') }}"
                    alt="FDTNexa"
                    class="brand-logo"
                >
                <span>FDTNexa</span>
            </a>

            <p class="footer-copy">
                Product of DreamForge Studio ·
            </p>
        </div>

        <div class="footer-links">
            <a href="#tools">Tools</a>
            <a href="#pricing">Pricing</a>
            <a href="{{ route('pricing') }}">All Pricing</a>
            <a href="{{ route('privacy.policy') }}">Privacy Policy</a>
            <a href="{{ route('terms.service') }}">Terms of Service</a>
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        </div>
    </div>
</footer>

</body>
</html>
