<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index()
    {
        $member = Member::where('user_id', Auth::id())->first();

        $subscriptionIds = $member->subscriptions()->pluck('id');

        $payments = Payment::whereIn('subscription_id', $subscriptionIds)
            ->with('subscription.subscriptionType')
            ->orderBy('payment_date', 'desc')
            ->paginate(10);

        return view('member.payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $member = Member::where('user_id', Auth::id())->first();
        $subscriptionIds = $member->subscriptions()->pluck('id');

        abort_unless($subscriptionIds->contains($payment->subscription_id), 403);

        $payment->load('subscription.subscriptionType');

        return view('member.payments.show', compact('payment'));
    }
}
