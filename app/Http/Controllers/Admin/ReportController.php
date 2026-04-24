<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Subscription;
use App\Models\Payment;
use App\Models\Attendance;
use App\Models\Coach;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function members(Request $request)
    {
        $query = Member::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $members = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        return view('admin.reports.members', compact('members'));
    }

    public function subscriptions(Request $request)
    {
        $query = Subscription::with(['member', 'subscriptionType', 'payments']);

        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === 'expired') {
                $query->where(function ($q) {
                    $q->where('status', 'expired')
                      ->orWhere(function ($q2) {
                          $q2->where('status', 'active')
                             ->where('end_date', '<', Carbon::today());
                      });
                });
            } elseif ($status === 'active') {
                $query->where('status', 'active')
                      ->where('end_date', '>=', Carbon::today());
            } else {
                $query->where('status', $status);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('member', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        $subscriptions = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        return view('admin.reports.subscriptions', compact('subscriptions'));
    }

    public function payments(Request $request)
    {
        $query = Payment::with(['subscription.member', 'subscription.subscriptionType']);

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('payment_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('payment_date', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('subscription.member', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        $payments = $query->orderBy('payment_date', 'desc')->paginate(20)->withQueryString();
        $totalAmount = $query->sum('amount');

        return view('admin.reports.payments', compact('payments', 'totalAmount'));
    }

    public function attendance(Request $request)
    {
        $query = Attendance::with('member');

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('member', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        $attendances = $query->orderBy('date', 'desc')->paginate(20)->withQueryString();

        return view('admin.reports.attendance', compact('attendances'));
    }

    public function coaches(Request $request)
    {
        $query = Coach::withCount(['trainingPrograms', 'trainingSessions']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        $coaches = $query->orderBy('first_name')->paginate(20)->withQueryString();

        return view('admin.reports.coaches', compact('coaches'));
    }
}
