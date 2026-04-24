<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiscountCoupon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DiscountCouponController extends Controller
{
    public function index(Request $request): View
    {
        $coupons = DiscountCoupon::query()
            ->when($request->input('keyword'), function ($q, $keyword) {
                $q->where('code', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            })
            ->when($request->input('status'), function ($q, $status) {
                $q->where('status', $status);
            })
            ->latest()
            ->paginate(10);

        return view('admin.discount_coupons.index', [
            'coupons' => $coupons,
            'filters' => $request->all(),
        ]);
    }

    public function create(): View
    {
        return view('admin.discount_coupons.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code'        => 'required|string|max:50|unique:discount_coupons,code',
            'type'        => 'required|in:percentage,fixed',
            'value'       => 'required|numeric|min:0.01',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'max_uses'    => 'nullable|integer|min:1',
            'status'      => 'required|in:active,inactive',
            'description' => 'nullable|string|max:500',
        ]);

        if ($validated['type'] === 'percentage' && $validated['value'] > 100) {
            return back()->withInput()->withErrors(['value' => 'نسبة الخصم لا يمكن أن تتجاوز 100%']);
        }

        DiscountCoupon::create($validated);

        logActivity('create_coupon', "تم إنشاء كوبون خصم: {$validated['code']}");

        return redirect()
            ->route('admin.discount-coupons.index')
            ->with('success', __('messages.coupons.created'));
    }

    public function edit(DiscountCoupon $discountCoupon): View
    {
        return view('admin.discount_coupons.edit', ['coupon' => $discountCoupon]);
    }

    public function update(Request $request, DiscountCoupon $discountCoupon): RedirectResponse
    {
        $validated = $request->validate([
            'code'        => ['required', 'string', 'max:50', Rule::unique('discount_coupons', 'code')->ignore($discountCoupon->id)],
            'type'        => 'required|in:percentage,fixed',
            'value'       => 'required|numeric|min:0.01',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'max_uses'    => 'nullable|integer|min:1',
            'status'      => 'required|in:active,inactive',
            'description' => 'nullable|string|max:500',
        ]);

        if ($validated['type'] === 'percentage' && $validated['value'] > 100) {
            return back()->withInput()->withErrors(['value' => 'نسبة الخصم لا يمكن أن تتجاوز 100%']);
        }

        $discountCoupon->update($validated);

        logActivity('update_coupon', "تم تعديل كوبون الخصم: {$discountCoupon->code}");

        return redirect()
            ->route('admin.discount-coupons.index')
            ->with('success', __('messages.coupons.updated'));
    }

    public function destroy(DiscountCoupon $discountCoupon): RedirectResponse
    {
        $code = $discountCoupon->code;

        if ($discountCoupon->used_count > 0) {
            return back()->with('error', __('messages.coupons.used_cannot_delete'));
        }

        $discountCoupon->delete();

        logActivity('delete_coupon', "تم حذف كوبون الخصم: {$code}");

        return redirect()
            ->route('admin.discount-coupons.index')
            ->with('success', __('messages.coupons.deleted'));
    }

    /**
     * AJAX endpoint: validate coupon code and return discount info.
     */
    public function validateCoupon(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $coupon = DiscountCoupon::where('code', $request->code)->first();

        if (!$coupon || !$coupon->isValid()) {
            return response()->json(['valid' => false, 'message' => 'كوبون غير صالح أو منتهي الصلاحية']);
        }

        return response()->json([
            'valid'   => true,
            'type'    => $coupon->type,
            'value'   => (float) $coupon->value,
            'message' => $coupon->type === 'percentage'
                ? "خصم {$coupon->value}%"
                : "خصم " . number_format($coupon->value, 2) . " د.أ",
        ]);
    }
}
