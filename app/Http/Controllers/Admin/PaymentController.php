<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\PaymentsExport;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Mpdf\Mpdf;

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

        return view('admin.payments.index', [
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

        return view('admin.payments.create', compact('subscriptions'));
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
            ->route('admin.payments.index')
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

        return view('admin.payments.show', compact('payment', 'financialSummary'));
    }

    public function edit(Payment $payment): View
    {
        $payment->load(['subscription.member', 'subscription.subscriptionType']);
        $subscriptions = Subscription::query()
            ->with(['member', 'subscriptionType'])
            ->latest()
            ->get();

        return view('admin.payments.edit', compact('payment', 'subscriptions'));
    }

    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'subscription_id' => 'required|exists:subscriptions,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date|before_or_equal:today',
            'payment_method' => 'required|in:cash,card,transfer',
            'notes' => 'nullable|string|max:1000',
        ]);

        $subscription = Subscription::findOrFail($validated['subscription_id']);
        $remainingExcludingCurrent = $subscription->remaining + (float) $payment->amount;

        if ($validated['amount'] > $remainingExcludingCurrent) {
            return redirect()->back()->withInput()
                ->with('error', __('messages.payments.amount_exceeds_remaining', ['remaining' => number_format($remainingExcludingCurrent, 2)]));
        }

        $payment->update($validated);

        logActivity('update_payment', "تم تعديل الدفعة رقم: {$payment->id}");

        return redirect()
            ->route('admin.payments.index')
            ->with('success', __('messages.payments.updated'));
    }

    public function exportExcel()
    {
        logActivity('export_excel', 'تصدير قائمة المدفوعات بصيغة Excel');

        return Excel::download(new PaymentsExport, 'payments.xlsx');
    }

    public function exportPdf()
    {
        logActivity('export_pdf', 'تصدير قائمة المدفوعات بصيغة PDF');

        $payments = Payment::with(['subscription.member', 'subscription.subscriptionType'])->get();

        $html = view('admin.payments.pdf', compact('payments'))->render();

        $mpdf = new Mpdf([
            'mode'           => 'utf-8',
            'format'         => 'A4-L',
            'directionality' => 'rtl',
            'default_font'   => 'cairo',
        ]);

        $mpdf->WriteHTML($html);

        return response($mpdf->Output('payments.pdf', 'S'))
            ->header('Content-Type', 'application/pdf');
    }
}
