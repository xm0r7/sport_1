<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\SubscriptionsExport;
use App\Models\DiscountCoupon;
use App\Models\Member;
use App\Models\Subscription;
use App\Models\SubscriptionType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Mpdf\Mpdf;

class SubscriptionController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = $request->input('keyword');
        $status = $request->input('status');
        $subscriptionTypeId = $request->input('subscription_type_id');

        $subscriptions = Subscription::query()
            ->with(['member', 'subscriptionType'])
            ->when($keyword, function ($query) use ($keyword) {
                $query->whereHas('member', function ($memberQuery) use ($keyword) {
                    $memberQuery->where('first_name', 'like', "%{$keyword}%")
                        ->orWhere('last_name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%")
                        ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$keyword}%"]);
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($subscriptionTypeId, function ($query) use ($subscriptionTypeId) {
                $query->where('subscription_type_id', $subscriptionTypeId);
            })
            ->latest()
            ->paginate(10);

        $subscriptionTypes = SubscriptionType::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.subscriptions.index', [
            'subscriptions' => $subscriptions,
            'subscriptionTypes' => $subscriptionTypes,
            'filters' => $request->all(),
        ]);
    }

    public function create(): View
    {
        $members = Member::query()->orderBy('first_name')->orderBy('last_name')->get();
        $subscriptionTypes = SubscriptionType::query()->active()->orderBy('name')->get();

        return view('admin.subscriptions.create', compact('members', 'subscriptionTypes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'subscription_type_id' => 'required|exists:subscription_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'final_price' => 'required|numeric|min:0.01',
            'status' => 'required|in:active,expired,cancelled',
            'notes' => 'nullable|string|max:1000',
            'coupon_code' => 'nullable|string|max:50',
        ]);

        if ($validated['status'] === 'active') {
            $hasActive = Subscription::where('member_id', $validated['member_id'])
                ->currentlyActive()
                ->exists();

            if ($hasActive) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', __('messages.subscriptions.active_exists_create'));
            }
        }

        // Process coupon if provided
        $couponCode = $request->input('coupon_code');
        unset($validated['coupon_code']);

        if ($couponCode) {
            $coupon = DiscountCoupon::where('code', $couponCode)->first();
            if ($coupon && $coupon->isValid()) {
                $subscriptionType = SubscriptionType::find($validated['subscription_type_id']);
                $basePrice = (float) $subscriptionType->price;
                $discountAmount = $coupon->calculateDiscount($basePrice);

                $validated['coupon_id'] = $coupon->id;
                $validated['base_price'] = $basePrice;
                $validated['discount_amount'] = $discountAmount;
                $validated['final_price'] = max(0, $basePrice - $discountAmount);

                $coupon->increment('used_count');
            }
        }

        $subscription = Subscription::create($validated);

        logActivity('create_subscription', "تم إنشاء اشتراك جديد للعضو رقم: {$subscription->member_id}");

        // Notify the member about the new subscription
        $member = Member::find($subscription->member_id);
        if ($member && $member->user_id) {
            notify($member->user_id, 'اشتراك جديد', 'تم إنشاء اشتراك جديد لك في النادي.', 'success', route('member.subscriptions.index'));
        }

        return redirect()
            ->route('admin.subscriptions.index')
            ->with('success', __('messages.subscriptions.created'));
    }

    public function show(Subscription $subscription): View
    {
        $subscription->load(['member', 'subscriptionType']);

        return view('admin.subscriptions.show', compact('subscription'));
    }

    public function edit(Subscription $subscription): View
    {
        $subscription->load(['member', 'subscriptionType']);
        $members = Member::query()->orderBy('first_name')->orderBy('last_name')->get();
        $subscriptionTypes = SubscriptionType::query()->orderBy('name')->get();

        return view('admin.subscriptions.edit', compact('subscription', 'members', 'subscriptionTypes'));
    }

    public function update(Request $request, Subscription $subscription): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'subscription_type_id' => 'required|exists:subscription_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'final_price' => 'required|numeric|min:0.01',
            'status' => 'required|in:active,expired,cancelled',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validated['status'] === 'active') {
            $hasActive = Subscription::where('member_id', $validated['member_id'])
                ->where('id', '!=', $subscription->id)
                ->currentlyActive()
                ->exists();

            if ($hasActive) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', __('messages.subscriptions.active_exists_activate'));
            }
        }

        $subscription->update($validated);

        logActivity('update_subscription', "تم تعديل الاشتراك رقم: {$subscription->id}");

        return redirect()
            ->route('admin.subscriptions.index')
            ->with('success', __('messages.subscriptions.updated'));
    }

    public function destroy(Subscription $subscription): RedirectResponse
    {
        $id = $subscription->id;
        $subscription->delete();

        logActivity('delete_subscription', "تم حذف الاشتراك رقم: {$id}");

        return redirect()
            ->route('admin.subscriptions.index')
            ->with('success', __('messages.subscriptions.deleted'));
    }

    public function exportExcel()
    {
        logActivity('export_excel', 'تصدير قائمة الاشتراكات بصيغة Excel');

        return Excel::download(new SubscriptionsExport, 'subscriptions.xlsx');
    }

    public function exportPdf()
    {
        logActivity('export_pdf', 'تصدير قائمة الاشتراكات بصيغة PDF');

        $subscriptions = Subscription::with(['member', 'subscriptionType'])->get();

        $html = view('admin.subscriptions.pdf', compact('subscriptions'))->render();

        $mpdf = new Mpdf([
            'mode'           => 'utf-8',
            'format'         => 'A4-L',
            'directionality' => 'rtl',
            'default_font'   => 'cairo',
        ]);

        $mpdf->WriteHTML($html);

        return response($mpdf->Output('subscriptions.pdf', 'S'))
            ->header('Content-Type', 'application/pdf');
    }
}
