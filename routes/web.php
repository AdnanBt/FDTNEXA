
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FieldToolController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\BulkGeneratorController;
use App\Http\Controllers\CompanyInvitationController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', function () {
    return view('welcome');
});

// Public Pricing Page
Route::get('/pricing', function () {
    return view('pricing');
})->name('pricing');

// Privacy Policy
Route::view('/privacy-policy', 'privacy-policy')
    ->name('privacy.policy');

// Terms of Service
Route::view('/terms-of-service', 'terms-of-service')
    ->name('terms.service');

/*
|--------------------------------------------------------------------------
| XML Sitemap for Google
|--------------------------------------------------------------------------
*/

Route::get('/sitemap.xml', function () {

    $baseUrl = 'https://fdtnexa.dreamsforgestudio.com';

    $pages = [
        '/',
        '/pricing',
        '/privacy-policy',
        '/terms-of-service',
    ];

    $urls = collect($pages)->map(function ($page) use ($baseUrl) {

        $location = htmlspecialchars(
            $baseUrl . $page,
            ENT_XML1 | ENT_QUOTES,
            'UTF-8'
        );

        return "    <url>\n"
            . "        <loc>{$location}</loc>\n"
            . "        <lastmod>" . now()->toDateString() . "</lastmod>\n"
            . "    </url>";

    })->implode("\n");

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
        . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n"
        . $urls . "\n"
        . '</urlset>';

    return response($xml, 200)
        ->header('Content-Type', 'application/xml; charset=UTF-8');

});
/*
|--------------------------------------------------------------------------
| Dashboard Route
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    $user = auth()->user();
    $userId = $user->id;

    // Field Tool report statistics
    $fieldReports = DB::table('generation_logs')
        ->where('user_id', $userId)
        ->where('tool_type', 'field_tool')
        ->count();

    // Bulk Generator file statistics
    $bulkFiles = DB::table('generation_logs')
        ->where('user_id', $userId)
        ->where('tool_type', 'bulk_generator')
        ->count();

    // Bulk Generator layer statistics
    $bulkLayers = DB::table('generation_logs')
        ->where('user_id', $userId)
        ->where('tool_type', 'bulk_generator')
        ->sum('quantity');

    // Subscription records
    $fieldSubscription = $user->subscription('field_tool');
    $bulkSubscription = $user->subscription('bulk_generator');

    // Field Tool trial
    $fieldTrialActive = $user->trial_ends_at
        && $user->trial_ends_at->isFuture();

    $trialDaysLeft = $fieldTrialActive
        ? (int) ceil(now()->diffInSeconds($user->trial_ends_at) / 86400)
        : 0;

    // Field Tool access
    $fieldToolAccess = $user->subscribed('field_tool')
        || $user->has_field_tool
        || $fieldTrialActive;

    // Bulk Generator access
    $bulkGeneratorAccess = $user->subscribed('bulk_generator');

    // Field Tool subscription status
    $fieldToolStatus = $user->subscribed('field_tool')
        ? (
            $fieldSubscription->onGracePeriod()
                ? 'Cancellation scheduled'
                : 'Active'
        )
        : (
            $user->has_field_tool
                ? 'Lifetime access'
                : (
                    $fieldTrialActive
                        ? 'Free trial'
                        : 'Not subscribed'
                )
        );

    // Bulk Generator subscription status
    $bulkGeneratorStatus = $bulkGeneratorAccess
        ? (
            $bulkSubscription->onGracePeriod()
                ? 'Cancellation scheduled'
                : 'Active'
        )
        : 'Not subscribed';

    // Cancellation dates
    $fieldCancellationDate = $fieldSubscription?->onGracePeriod()
        ? $fieldSubscription->ends_at
        : null;

    $bulkCancellationDate = $bulkSubscription?->onGracePeriod()
        ? $bulkSubscription->ends_at
        : null;

    return view('dashboard', compact(
        'fieldReports',
        'bulkFiles',
        'bulkLayers',
        'fieldToolAccess',
        'bulkGeneratorAccess',
        'fieldToolStatus',
        'bulkGeneratorStatus',
        'trialDaysLeft',
        'fieldTrialActive',
        'fieldCancellationDate',
        'bulkCancellationDate'
    ));

})->middleware(['auth', 'verified'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| Protected Application Routes
|--------------------------------------------------------------------------
|
| Users must be logged in and have a verified email address.
|
*/

Route::middleware(['auth', 'verified'])->group(function () {

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    // Stripe Customer Billing Portal
    Route::get('/billing-portal', [PaymentController::class, 'billingPortal'])
        ->name('billing.portal');


    // Field Tool Routes
    Route::get('/field-tool', [FieldToolController::class, 'index'])
        ->name('field-tool.index');

    Route::post('/field-tool/generate', [FieldToolController::class, 'generateExcel'])
        ->name('field-tool.generate');


    // Offline Field Tool Route
    Route::get('/field-tool/offline', function () {
        return view('tools.field-tool-offline');
    })->name('field-tool.offline');


    // Subscription and Payment Routes
    Route::post('/buy-field-tool', [PaymentController::class, 'buyFieldTool'])
        ->name('buy.field.tool');

    Route::post('/subscribe/monthly', [PaymentController::class, 'subscribeMonthly'])
        ->name('subscribe.monthly');

    Route::post('/subscribe/yearly', [PaymentController::class, 'subscribeYearly'])
        ->name('subscribe.yearly');


    // Bulk Generator Routes
    Route::get('/bulk-generator', [BulkGeneratorController::class, 'index'])
        ->name('bulk.index');

    Route::post('/bulk-generator/generate', [BulkGeneratorController::class, 'generate'])
        ->name('bulk.generate');


    // Company Technician Invitation Routes
    Route::post('/company/invitations', [CompanyInvitationController::class, 'store'])
        ->name('company.invitations.store');

    Route::get('/company/invitations/{token}', [CompanyInvitationController::class, 'show'])
        ->name('company.invitations.show');

    Route::post('/company/invitations/{token}/accept', [CompanyInvitationController::class, 'accept'])
        ->name('company.invitations.accept');

});


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
