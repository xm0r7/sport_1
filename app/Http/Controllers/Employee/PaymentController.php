<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = $request->input('keyword');
        $paymentMethod = $request->input('payment_method');

        $payments = Payment::query()
            ->with(['subscription.member', 'subscription.subscriptionType'])
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('receipt_number', 'like', "%{$keyword}%")
                    ->orWhereHas('subscription.member', function ($memberQuery) use ($keyword) {
                        $memberQuery->where('first_name', 'like', "%{$keyword}%")
                            ->orWhere('last_name', 'like', "%{$keyword}%")
                            ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$keyword}%"]);
                    });
            })
            ->when($paymentMethod, function ($query) use ($paymentMethod) {
                $query->where('payment_method', $paymentMethod);
            })
            ->latest()
            ->paginate(10);

        return view('employee.payments.index', [
            'payments' => $payments,
            'filters' => $request->all(),
        ]);
    }

    public function create(): View
    {
        $subscriptions = Subscription::query()
            ->with(['member', 'subscriptionType'])
            ->where('status', 'active')
            ->latest()
            ->get()
            ->map(function ($subscription) {
                $subscription->total_paid_amount = $subscription->total_paid;
                $subscription->remaining_amount = $subscription->remaining;
                return $subscription;
            });

        return view('employee.payments.create', compact('subscriptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subscription_id' => 'required|exists:subscriptions,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date|before_or_equal:today',
            'payment_method' => 'required|in:cash,card,transfer',
            'notes' => 'nullable|string|max:1000',
        ]);

        $subscription = Subscription::findOrFail($validated['subscription_id']);

        if ($subscription->status === 'cancelled') {
            return redirect()->back()->withInput()
                ->with('error', __('messages.payments.cancelled_subscription'));
        }

        if ($validated['amount'] > $subscription->remaining) {
            return redirect()->back()->withInput()
                ->with('error', __('messages.payments.amount_exceeds_remaining', ['remaining' => number_format($subscription->remaining, 2)]));
        }

        $payment = Payment::create($validated);

        $payment->update([
            'receipt_number' => sprintf('PAY-%s-%04d', date('Y'), $payment->id),
        ]);

        logActivity('create_payment', "تم تسجيل دفعة جديدة بمبلغ {$payment->amount} للاشتراك رقم: {$payment->subscription_id}");

        // Notify the member about the new payment
        $subscription = Subscription::with('member')->find($payment->subscription_id);
        if ($subscription && $subscription->member && $subscription->member->user_id) {
            notify($subscription->member->user_id, 'دفعة جديدة', "تم تسجيل دفعة بمبلغ {$payment->amount} لاشتراكك.", 'success', route('member.subscriptions.index'));
        }

        return redirect()
            ->route('employee.payments.index')
            ->with('success', __('messages.payments.created'));
    }

    public function show(Payment $payment): View
    {
        $payment->load(['subscription.member', 'subscription.subscriptionType']);

        $subscription = $payment->subscription;
        $financialSummary = null;
        if ($subscription) {
            $financialSummary = [
                'final_price' => (float) $subscription->final_price,
                'total_paid' => $subscription->total_paid,
                'remaining' => $subscription->remaining,
            ];
        }

        return view('employee.payments.show', compact('payment', 'financialSummary'));
    }
}
