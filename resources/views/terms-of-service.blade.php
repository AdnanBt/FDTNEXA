
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms of Service | FDTNexa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            background: #0B1220;
            color: #d1d5db;
            font-family: Arial, sans-serif;
            line-height: 1.7;
        }

        .cyan { color: #149FCB; }

        .page {
            max-width: 900px;
            margin: auto;
            padding: 45px 24px 70px;
        }

        header {
            border-bottom: 1px solid #263449;
            padding: 20px 24px;
        }

        header .inner {
            max-width: 1100px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        a { color: #149FCB; text-decoration: none; }
        a:hover { text-decoration: underline; }

        h1 { color: white; font-size: 34px; margin-bottom: 8px; }
        h2 { color: #149FCB; font-size: 20px; margin-top: 32px; }
        p, li { color: #b8c4d3; }
        ul { padding-left: 24px; }

        .updated {
            color: #8493a7;
            font-size: 13px;
            margin-bottom: 30px;
        }

        .notice {
            border-left: 3px solid #149FCB;
            background: #111d30;
            padding: 15px 18px;
            border-radius: 6px;
            margin: 25px 0;
        }

        footer {
            border-top: 1px solid #263449;
            padding-top: 25px;
            margin-top: 50px;
            color: #8493a7;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .page { padding: 30px 18px 50px; }
            h1 { font-size: 28px; }
            header .inner { flex-wrap: wrap; }
        }
    </style>
</head>
<body>

<header>
    <div class="inner">
        <a href="{{ url('/') }}" style="font-size:24px;font-weight:bold;color:white;">
            <span class="cyan">FDT</span>Nexa
        </a>
        <a href="{{ url('/') }}">Back to Home</a>
    </div>
</header>

<main class="page">

    <h1>Terms of Service</h1>
    <p class="updated">Last updated: December 7, 2026</p>

    <div class="notice">
        Please read these Terms of Service carefully before using FDTNexa.
        By accessing or using the platform, you agree to these terms.
    </div>

    <h2>1. About FDTNexa</h2>
    <p>
        FDTNexa is an engineering software platform developed and published
        by DreamForge Studio. It provides digital tools intended to assist
        users with field testing documentation and Excel report generation.
    </p>

    <h2>2. Account Registration</h2>
    <p>To use subscription-based features, you may need to create an account.
        You agree to:</p>
    <ul>
        <li>Provide accurate registration information.</li>
        <li>Keep your login credentials confidential.</li>
        <li>Be responsible for activity carried out through your account.</li>
        <li>Notify us if you believe your account has been accessed without permission.</li>
    </ul>
    <p>You must not share, sell, or transfer your account without our written permission.</p>

    <h2>3. Services and Tools</h2>
    <p>FDTNexa currently offers the following individual subscription tools:</p>
    <ul>
        <li><strong>Field Checklist Tool:</strong> assists with field testing calculations and report generation.</li>
        <li><strong>Bulk Generator:</strong> assists with generating multiple Excel report sheets.</li>
    </ul>
    <p>
        Features, availability, and functionality may change as the platform
        develops. We will make reasonable efforts to keep the service available,
        but uninterrupted operation is not guaranteed.
    </p>

    <h2>4. Free Trial</h2>
    <p>
        Eligible new users may receive a seven-day free trial of the Field
        Checklist Tool. The trial begins when the user first accesses the
        Field Tool, not necessarily when the account is registered.
    </p>
    <p>
        After the trial expires, an active Field Tool subscription is required
        to continue using subscription-protected features. Trial eligibility
        and availability may be subject to change.
    </p>

    <h2>5. Subscription Plans and Pricing</h2>
    <p>Current individual subscription prices are:</p>
    <ul>
        <li><strong>Field Checklist Tool:</strong> $3 USD per month.</li>
        <li><strong>Bulk Generator Monthly:</strong> $5 USD per month.</li>
        <li><strong>Bulk Generator Yearly:</strong> $60 USD per year.</li>
    </ul>
    <p>
        Prices are displayed in USD. Applicable taxes, if any, may be handled
        during checkout depending on the payment provider and location.
    </p>
    <p>
        Subscription prices and plans may change. Any applicable changes to
        existing subscriptions will be communicated as required by law.
    </p>

    <h2>6. Payments and Automatic Renewal</h2>
    <p>
        Payments are processed securely through Stripe. FDTNexa does not
        directly store your full payment card details.
    </p>
    <p>
        Subscriptions are recurring plans. Unless cancelled, a subscription
        may automatically renew at the end of its billing period according
        to the terms shown during checkout.
    </p>
    <p>
        You authorize the payment provider to charge the applicable subscription
        fee using your selected payment method for recurring billing.
    </p>

    <h2>7. Cancellation</h2>
    <p>
        You can manage or cancel eligible subscriptions through the billing
        management options provided in your FDTNexa account.
    </p>
    <p>
        When a subscription is cancelled, access may remain available until
        the end of the already-paid billing period, depending on the
        subscription status and applicable billing terms.
    </p>
    <p>
        Cancellation prevents future renewals but does not automatically
        guarantee a refund for previous payments.
    </p>

    <h2>8. Failed Payments and Access</h2>
    <p>
        If a subscription payment fails, access to the associated paid
        features may be restricted according to the subscription status
        and payment provider's billing process.
    </p>
    <p>
        You are responsible for keeping your payment method valid and
        resolving outstanding payment issues.
    </p>

    <h2>9. User Responsibilities</h2>
    <p>You agree not to:</p>
    <ul>
        <li>Use FDTNexa for unlawful purposes.</li>
        <li>Attempt to gain unauthorized access to the platform or its systems.</li>
        <li>Interfere with the security or operation of the service.</li>
        <li>Copy, resell, redistribute, or commercially exploit the platform without permission.</li>
        <li>Upload malicious files or attempt to harm other users or the service.</li>
        <li>Misrepresent generated reports or knowingly use incorrect input data.</li>
    </ul>

    <h2>10. Reports, Calculations, and Professional Responsibility</h2>
    <p>
        FDTNexa provides software tools to assist with calculations and
        documentation. Generated reports and calculations must be reviewed
        by qualified personnel before being used for engineering,
        construction, testing, compliance, or other professional decisions.
    </p>
    <p>
        You are responsible for the accuracy of the information you enter
        and for independently checking generated results. FDTNexa does not
        replace professional engineering judgment, applicable standards,
        project specifications, or required quality-control procedures.
    </p>

    <h2>11. Generated Files and Data</h2>
    <p>
        You are responsible for reviewing, downloading, and safely storing
        your generated reports and other files.
    </p>
    <p>
        Do not assume that generated files will remain available indefinitely.
        Keep your own copies of important project documents and records.
    </p>

    <h2>12. Intellectual Property</h2>
    <p>
        FDTNexa's platform, branding, design, software, and related materials
        are owned by DreamForge Studio or its respective licensors and are
        protected by applicable intellectual property laws.
    </p>
    <p>
        These Terms do not transfer ownership of the platform or its
        underlying software to you.
    </p>

    <h2>13. Third-Party Services</h2>
    <p>
        FDTNexa may rely on third-party services for payment processing,
        hosting, or other platform functionality. Those services may have
        their own terms and privacy policies.
    </p>
    <p>
        Stripe's privacy information is available at
        <a href="https://stripe.com/privacy" target="_blank" rel="noopener noreferrer">
            Stripe Privacy Policy
        </a>.
    </p>

    <h2>14. Service Availability and Changes</h2>
    <p>
        We may update, improve, suspend, or discontinue features when
        reasonably necessary for maintenance, security, technical,
        or business reasons.
    </p>
    <p>
        We do not guarantee that the platform will always be available
        without interruption, errors, or data loss.
    </p>

    <h2>15. Disclaimer and Limitation of Liability</h2>
    <p>
        To the extent permitted by applicable law, FDTNexa is provided
        on an "as is" and "as available" basis without warranties that
        cannot legally be excluded.
    </p>
    <p>
        To the extent permitted by applicable law, DreamForge Studio
        will not be liable for indirect, incidental, special, or
        consequential losses arising from the use of or inability to
        use the platform.
    </p>
    <p>
        Nothing in these Terms excludes or limits liability where doing
        so would be unlawful.
    </p>

    <h2>16. Suspension or Termination</h2>
    <p>
        We may suspend or terminate access where reasonably necessary
        if a user violates these Terms, creates a security risk,
        engages in unlawful activity, or misuses the platform.
    </p>

    <h2>17. Changes to These Terms</h2>
    <p>
        We may revise these Terms as FDTNexa evolves. Updated Terms will
        be published on this page with a revised "Last updated" date.
        Continued use after changes take effect may constitute acceptance
        where permitted by applicable law.
    </p>

    <h2>18. Contact</h2>
    <p>
        For questions about these Terms, contact:
    </p>
    <p>
        <strong>DreamForge Studio</strong><br>
        Email: <a href="mailto:support@YOUR-DOMAIN.com">support@YOUR-DOMAIN.com</a>
    </p>

    <footer>
        <p>
            © {{ date('Y') }} DreamForge Studio. All rights reserved.
            <br>
            <a href="{{ url('/') }}">Home</a>
            &nbsp; | &nbsp;
            <a href="{{ route('privacy.policy') }}">Privacy Policy</a>
        </p>
    </footer>

</main>
</body>
</html>
