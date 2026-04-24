<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    public function index()
    {
        $member = Member::where('user_id', Auth::id())->first();

        $subscriptions = $member->subscriptions()
            ->with('subscriptionType')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('member.subscriptions.index', compact('subscriptions'));
    }

    public function show(Subscription $subscription)
    {
        $member = Member::where('user_id', Auth::id())->first();

        abort_unless($subscription->member_id === $member->id, 403);

        $subscription->load('subscriptionType', 'payments');

        return view('member.subscriptions.show', compact('subscription'));
    }
}
