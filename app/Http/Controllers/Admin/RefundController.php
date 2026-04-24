<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Refund;
use App\Models\Subscription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RefundController extends Controller
{
    public function index(Request $request): View
    {
        $refunds = Refund::query()
            ->with(['payment.subscription.member', 'subscription.member', 'processedBy'])
            ->when($request->input('status'), function ($q, $status) {
                $q->where('status', $status);
            })
            ->when($request->input('keyword'), function ($q, $keyword) {
                $q->whereHas('subscription.member', function ($mq) use ($keyword) {
                    $mq->where('first_name', 'like', "%{$keyword}%")
                        ->orWhere('last_name', 'like', "%{$keyword}%");
                });
            })
            ->latest()
            ->paginate(10);

        return view('admin.refunds.index', [
            'refunds' => $refunds,
            'filters' => $request->all(),
        ]);
    }

    public function create(): View
    {
        $subscriptions = Subscription::with(['member', 'subscriptionType', 'payments.refunds'])
            ->whereHas('payments')
            ->latest()
            ->get();

        // Pre-compute available refund amount per payment
        $subscriptions->each(function ($sub) {
            $sub->payments->each(function ($payment) {
                $existingRefunds = $payment->refunds
                    ->whereIn('status', ['pending', 'approved'])
                    ->sum('amount');
                $payment->available = round($payment->amount - $existingRefunds, 2);
            });
        });

        return view('admin.refunds.create', compact('subscriptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'payment_id'      => 'required|exists:payments,id',
            'subscription_id' => 'required|exists:subscriptions,id',
            'amount'          => 'required|numeric|min:0.01',
            'reason'          => 'required|string|max:1000',
        ]);

        $payment = Payment::findOrFail($validated['payment_id']);
        $existingRefunds = Refund::where('payment_id', $payment->id)
            ->whereIn('status', ['pending', 'approved'])
            ->sum('amount');

        if (($existingRefunds + $validated['amount']) > $payment->amount) {
            return back()->withInput()->with('error', __('messages.refunds.amount_exceeds_available'));
        }

        $validated['status'] = 'pending';
        Refund::create($validated);

        logActivity('create_refund', "تم إنشاء طلب استرداد للدفعة رقم: {$payment->id}");

        return redirect()
            ->route('admin.refunds.index')
            ->with('success', __('messages.refunds.created'));
    }

    public function approve(Refund $refund): RedirectResponse
    {
        if ($refund->status !== 'pending') {
            return back()->with('error', __('messages.refunds.cannot_approve'));
        }

        $refund->update([
            'status'       => 'approved',
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ]);

        logActivity('approve_refund', "تمت الموافقة على استرداد رقم: {$refund->id}");

        $member = $refund->subscription->member ?? null;
        if ($member && $member->user_id) {
            notify($member->user_id, 'استرداد مالي', 'تمت الموافقة على طلب الاسترداد الخاص بك بمبلغ ' . number_format($refund->amount, 2), 'success');
        }

        return back()->with('success', __('messages.refunds.approved'));
    }

    public function reject(Request $request, Refund $refund): RedirectResponse
    {
        if ($refund->status !== 'pending') {
            return back()->with('error', __('messages.refunds.cannot_reject'));
        }

        $request->validate(['admin_notes' => 'nullable|string|max:500']);

        $refund->update([
            'status'       => 'rejected',
            'processed_by' => Auth::id(),
            'processed_at' => now(),
            'admin_notes'  => $request->input('admin_notes'),
        ]);

        logActivity('reject_refund', "تم رفض استرداد رقم: {$refund->id}");

        return back()->with('success', __('messages.refunds.rejected'));
    }
}
