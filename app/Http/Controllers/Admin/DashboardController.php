<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Employee;
use App\Models\Coach;
use App\Models\Member;
use App\Models\Subscription;
use App\Models\Payment;
use App\Models\Attendance;
use App\Models\TrainingProgram;
use App\Models\TrainingSession;
use App\Services\NotificationService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $activeSubscriptions = Subscription::where('status', 'active')
            ->where('end_date', '>=', Carbon::today())
            ->count();

        $expiredSubscriptions = Subscription::where(function ($q) {
            $q->where('status', 'expired')
              ->orWhere(function ($q2) {
                  $q2->where('status', 'active')
                     ->where('end_date', '<', Carbon::today());
              });
        })->count();

        // Generate subscription & session alerts
        NotificationService::generateSubscriptionAlerts();
        NotificationService::generateSessionAlerts();

        return view('admin.dashboard', [
            'totalUsers'            => User::count(),
            'totalEmployees'        => Employee::count(),
            'totalCoaches'          => Coach::count(),
            'totalMembers'          => Member::count(),
            'activeSubscriptions'   => $activeSubscriptions,
            'expiredSubscriptions'  => $expiredSubscriptions,
            'totalPayments'         => Payment::sum('amount'),
            'todayAttendance'       => Attendance::whereDate('date', Carbon::today())->count(),
            'totalPrograms'         => TrainingProgram::count(),
            'totalSessions'         => TrainingSession::count(),
        ]);
    }
}
