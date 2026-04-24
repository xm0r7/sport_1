<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $member = Member::where('user_id', Auth::id())->first();

        if (!$member) {
            return view('member.dashboard', [
                'member' => null,
                'currentSubscription' => null,
                'totalSubscriptions' => 0,
                'totalPaid' => 0,
                'attendanceCount' => 0,
                'upcomingSessions' => collect(),
                'activePrograms' => collect(),
            ]);
        }

        // Generate subscription & session alerts for this member
        NotificationService::generateSubscriptionAlerts();
        NotificationService::generateSessionAlerts();

        $currentSubscription = $member->subscriptions()
            ->with('subscriptionType')
            ->currentlyActive()
            ->first();

        $totalSubscriptions = $member->subscriptions()->count();

        $totalPaid = $member->subscriptions->sum(function ($sub) {
            return $sub->total_paid;
        });

        $attendanceCount = $member->attendances()->count();

        $upcomingSessions = $member->trainingSessions()
            ->where('status', 'scheduled')
            ->where('date', '>=', Carbon::today())
            ->with('trainingProgram', 'coach')
            ->orderBy('date')
            ->limit(5)
            ->get();

        $activePrograms = $member->trainingPrograms()
            ->where('status', 'active')
            ->with('coach')
            ->get();

        return view('member.dashboard', compact(
            'member',
            'currentSubscription',
            'totalSubscriptions',
            'totalPaid',
            'attendanceCount',
            'upcomingSessions',
            'activePrograms'
        ));
    }
}
