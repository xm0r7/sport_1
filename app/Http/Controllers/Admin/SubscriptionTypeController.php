<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionType;
use Illuminate\Http\Request;

class SubscriptionTypeController extends Controller
{
    /**
     * Display a listing of subscription types.
     */
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        $status = $request->input('status');

        $subscriptionTypes = SubscriptionType::query()
            ->when($keyword, function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            })
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->orderBy('name')
            ->paginate(10);

        return view('admin.subscription-types.index', [
            'subscriptionTypes' => $subscriptionTypes,
            'filters' => $request->all()
        ]);
    }

    /**
     * Show the form for creating a new subscription type.
     */
    public function create()
    {
        return view('admin.subscription-types.create');
    }

    /**
     * Store a newly created subscription type.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:subscription_types,name',
            'duration_days' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0.01',
            'status' => 'required|in:active,inactive',
            'description' => 'nullable|string|max:1000'
        ]);

        $subscriptionType = SubscriptionType::create($validated);

        logActivity('create_subscription_type', "تم إنشاء نوع اشتراك جديد: {$subscriptionType->name}");

        return redirect()
            ->route('admin.subscription-types.index')
            ->with('success', __('messages.subscription_types.created'));
    }

    /**
     * Display the specified subscription type.
     */
    public function show(SubscriptionType $subscriptionType)
    {
        return view('admin.subscription-types.show', compact('subscriptionType'));
    }

    /**
     * Show the form for editing the specified subscription type.
     */
    public function edit(SubscriptionType $subscriptionType)
    {
        return view('admin.subscription-types.edit', compact('subscriptionType'));
    }

    /**
     * Update the specified subscription type.
     */
    public function update(Request $request, SubscriptionType $subscriptionType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:subscription_types,name,' . $subscriptionType->id,
            'duration_days' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0.01',
            'status' => 'required|in:active,inactive',
            'description' => 'nullable|string|max:1000'
        ]);

        $subscriptionType->update($validated);

        logActivity('update_subscription_type', "تم تعديل نوع الاشتراك: {$subscriptionType->name}");

        return redirect()
            ->route('admin.subscription-types.index')
            ->with('success', __('messages.subscription_types.updated'));
    }

    /**
     * Remove the specified subscription type from storage.
     */
    public function destroy(SubscriptionType $subscriptionType)
    {
        // Hard delete the subscription type
        $name = $subscriptionType->name;
        $subscriptionType->delete();

        logActivity('delete_subscription_type', "تم حذف نوع الاشتراك: {$name}");

        return redirect()
            ->route('admin.subscription-types.index')
            ->with('success', __('messages.subscription_types.deleted'));
    }

    /**
     * Toggle subscription type status.
     */
    public function toggle(SubscriptionType $subscriptionType)
    {
        $subscriptionType->status = $subscriptionType->status === 'active' ? 'inactive' : 'active';
        $subscriptionType->save();

        $action = $subscriptionType->status === 'active' ? 'تفعيل' : 'تعطيل';
        logActivity('toggle_subscription_type', "تم {$action} نوع الاشتراك: {$subscriptionType->name}");

        return redirect()
            ->route('admin.subscription-types.index')
            ->with('success', "تم {$action} نوع الاشتراك بنجاح");
    }
}