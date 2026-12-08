<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Tool 1: Field Tool subscription — $3/month.
     */
    public function buyFieldTool(Request $request)
    {
        return $this->startCheckout(
            request: $request,
            subscriptionName: 'field_tool',
            priceId: config('cashier.prices.field_tool'),
            successRoute: 'field-tool.index'
        );
    }

    /**
     * Tool 2: Bulk Generator — $5/month.
     */
    public function subscribeMonthly(Request $request)
    {
        return $this->startCheckout(
            request: $request,
            subscriptionName: 'bulk_generator',
            priceId: config('cashier.prices.bulk_monthly'),
            successRoute: 'bulk.index'
        );
    }

    /**
     * Tool 2: Bulk Generator — $60/year.
     */
    public function subscribeYearly(Request $request)
    {
        return $this->startCheckout(
            request: $request,
            subscriptionName: 'bulk_generator',
            priceId: config('cashier.prices.bulk_yearly'),
            successRoute: 'bulk.index'
        );
    }

    /**
     * Open Stripe Customer Billing Portal.
     */
    public function billingPortal(Request $request)
    {
        $user = $request->user();

        if (!$user->hasStripeId()) {
            return redirect()
                ->route('pricing')
                ->with('error', 'No Stripe billing account was found.');
        }

        return $user->redirectToBillingPortal(
            route('dashboard')
        );
    }

    /**
     * Create Stripe Checkout for an individual tool subscription.
     */
    private function startCheckout(
        Request $request,
        string $subscriptionName,
        ?string $priceId,
        string $successRoute
    ) {
        $user = $request->user();

        if ($user->subscribed($subscriptionName)) {
            return redirect()
                ->route($successRoute)
                ->with('info', 'You already have an active subscription for this tool.');
        }

        if (empty($priceId)) {
            return redirect()
                ->route('pricing')
                ->with('error', 'Stripe pricing is not configured yet. Please try again later.');
        }

        return $user
            ->newSubscription($subscriptionName, $priceId)
            ->checkout([
                'success_url' => route($successRoute) . '?payment=success',
                'cancel_url' => route('pricing') . '?payment=cancelled',
            ]);
    }
}
