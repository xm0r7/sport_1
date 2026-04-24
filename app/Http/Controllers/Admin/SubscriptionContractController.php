<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;

class SubscriptionContractController extends Controller
{
    public function show(Subscription $subscription)
    {
        $subscription->load(['member', 'subscriptionType']);
        $settings = \App\Models\Setting::first();

        return view('admin.subscription_contracts.show', compact('subscription', 'settings'));
    }
}
