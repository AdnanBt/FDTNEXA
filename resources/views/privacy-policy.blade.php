
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Privacy Policy | FDTNexa</title>
    <meta name="description" content="Learn how FDTNexa collects, uses, and protects your information.">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            background: #0B1220;
            color: #F4F8FC;
            font-family: Inter, system-ui, sans-serif;
            line-height: 1.8;
        }

        .container {
            width: min(900px, calc(100% - 36px));
            margin: auto;
        }

        header {
            border-bottom: 1px solid #26364B;
        }

        .nav {
            min-height: 75px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .brand {
            font-size: 23px;
            font-weight: 850;
            text-decoration: none;
            color: white;
        }

        .brand span { color: #22C7E8; }

        a { color: #22C7E8; }

        .back {
            text-decoration: none;
            color: #B8C7D9;
            font-size: 14px;
        }

        main { padding: 65px 0; }

        .eyebrow {
            color: #20C9B0;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        h1 {
            margin: 10px 0;
            font-size: clamp(34px, 5vw, 48px);
            line-height: 1.2;
        }

        .intro {
            color: #A4B3C7;
            margin-bottom: 35px;
        }

        .notice {
            padding: 17px 20px;
            border: 1px solid #29445B;
            border-radius: 12px;
            background: #111C2E;
            color: #A4B3C7;
            font-size: 14px;
        }

        section {
            padding: 25px 0;
            border-bottom: 1px solid #26364B;
        }

        h2 {
            color: #22C7E8;
            font-size: 21px;
            margin-bottom: 10px;
        }

        p, li { color: #B8C7D9; }

        ul { padding-left: 22px; }

        footer {
            border-top: 1px solid #26364B;
            padding: 25px 0;
            color: #8193A9;
            font-size: 13px;
        }
    </style>
</head>

<body>

<header>
    <div class="container nav">
        <a href="{{ url('/') }}" class="brand">
            FDT<span>Nexa</span>
        </a>

        <a href="{{ url('/') }}" class="back">
            ← Back to Home
        </a>
    </div>
</header>

<main class="container">

    <div class="eyebrow">Legal information</div>

    <h1>Privacy Policy</h1>

    <p class="intro">
        This Privacy Policy explains how FDTNexa handles information
        when you use our website and engineering software services.
    </p>

    <div class="notice">
        <strong>Last updated:</strong> December 7, 2026

        <p>
            This is an initial policy draft. Before public launch,
            review it against your actual hosting, analytics, payment,
            and data-retention practices and obtain appropriate legal review.
        </p>
    </div>

    <section>
        <h2>1. Who We Are</h2>

        <p>
            FDTNexa is an engineering software platform published by
            DreamForge Studio.
        </p>

        <p>
            For privacy-related questions, contact:
            <strong>support@YOUR-DOMAIN.com</strong>
        </p>

        <p>
            This is a temporary contact placeholder and must be replaced
            with a working business email before launch.
        </p>
    </section>

    <section>
        <h2>2. Information We May Collect</h2>

        <p>Depending on how you use FDTNexa, information may include:</p>

        <ul>
            <li>Account information, such as your name and email address.</li>
            <li>Authentication and account security information.</li>
            <li>Subscription and billing status.</li>
            <li>Project information entered into engineering tools.</li>
            <li>Uploaded files, such as project logos and report inputs.</li>
            <li>Generated reports and application usage records.</li>
            <li>Technical information required to operate and secure the service.</li>
        </ul>
    </section>

    <section>
        <h2>3. How We Use Information</h2>

        <p>Information may be used to:</p>

        <ul>
            <li>Create and manage customer accounts.</li>
            <li>Provide Field Tool and Bulk Generator functionality.</li>
            <li>Generate engineering reports and Excel workbooks.</li>
            <li>Process and manage subscriptions.</li>
            <li>Maintain application security and prevent misuse.</li>
            <li>Provide customer support.</li>
            <li>Improve the reliability and performance of FDTNexa.</li>
        </ul>
    </section>

    <section>
        <h2>4. Payments and Subscriptions</h2>

        <p>
            FDTNexa uses Stripe for subscription checkout and payment-related
            services.
        </p>

        <p>
            Payment information is handled through Stripe's payment
            infrastructure. FDTNexa may receive subscription and transaction
            information needed to manage your account and provide access
            to paid tools.
        </p>

        <p>
            For more information about Stripe's data practices, visit
            <a href="https://stripe.com/privacy" target="_blank" rel="noopener noreferrer">
                Stripe's Privacy Policy
            </a>.
        </p>
    </section>

    <section>
        <h2>5. Files and Generated Reports</h2>

        <p>
            FDTNexa allows users to enter project information, upload
            supported logos, and generate Excel reports.
        </p>

        <p>
            Users should avoid entering confidential, sensitive, or
            unnecessary personal information into project fields.
        </p>

        <p>
            The actual handling, temporary storage, retention, and deletion
            of uploaded and generated files depend on the application
            configuration and hosting environment. These practices must
            be verified and documented before launch.
        </p>
    </section>

    <section>
        <h2>6. Data Sharing and Service Providers</h2>

        <p>
            Information may be processed by service providers required
            to operate FDTNexa, such as payment processing, hosting,
            infrastructure, and security providers.
        </p>

        <p>
            Information should only be shared as necessary to provide
            the service, meet legal obligations, protect the platform,
            or respond to authorized requests.
        </p>
    </section>

    <section>
        <h2>7. Data Security</h2>

        <p>
            We use appropriate technical and organizational measures
            intended to protect information handled by FDTNexa.
        </p>

        <p>
            No online service can guarantee absolute security.
            Users should protect their login credentials and notify
            us of suspected unauthorized account access.
        </p>
    </section>

    <section>
        <h2>8. Data Retention</h2>

        <p>
            Information may be retained for as long as necessary to
            operate accounts, provide services, maintain business
            records, resolve disputes, and comply with applicable laws.
        </p>

        <p>
            Specific retention and deletion periods will depend on
            the data type and applicable operational requirements.
        </p>
    </section>

    <section>
        <h2>9. Your Privacy Rights</h2>

        <p>
            Depending on your location and applicable law, you may
            have rights to request access to, correction of, or deletion
            of your personal information, or to object to certain
            processing activities.
        </p>

        <p>
            Contact us using the privacy contact details above to
            submit a request. We may need to verify your identity.
        </p>
    </section>

    <section>
        <h2>10. Cookies and Sessions</h2>

        <p>
            FDTNexa may use cookies and similar technologies required
            for login sessions, security, and application functionality.
        </p>

        <p>
            Any additional analytics or advertising technologies should
            be disclosed here before they are enabled.
        </p>
    </section>

    <section>
        <h2>11. Children's Privacy</h2>

        <p>
            FDTNexa is designed as professional engineering software
            and is not intended to be directed toward children.
        </p>
    </section>

    <section>
        <h2>12. Changes to This Policy</h2>

        <p>
            We may update this Privacy Policy as FDTNexa develops.
            Updated versions will be published on this page with
            a revised update date.
        </p>
    </section>

    <section>
        <h2>13. Contact</h2>

        <p>
            For privacy questions or requests, contact:
        </p>

        <p>
            <strong>DreamForge Studio</strong><br>
            FDTNexa Privacy Support<br>
            support@YOUR-DOMAIN.com
        </p>
    </section>

</main>

<footer>
    <div class="container">
        © {{ date('Y') }} FDTNexa · Product of DreamForge Studio
    </div>
</footer>

</body>
</html>
