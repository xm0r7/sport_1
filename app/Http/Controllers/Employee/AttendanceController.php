<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Member;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = $request->input('keyword');
        $date = $request->input('date');

        $attendances = Attendance::query()
            ->with('member')
            ->when($keyword, function ($query) use ($keyword) {
                $query->whereHas('member', function ($q) use ($keyword) {
                    $q->where('first_name', 'like', "%{$keyword}%")
                        ->orWhere('last_name', 'like', "%{$keyword}%")
                        ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$keyword}%"]);
                });
            })
            ->when($date, function ($query) use ($date) {
                $query->whereDate('date', $date);
            })
            ->latest('date')
            ->latest('check_in')
            ->paginate(15);

        return view('employee.attendance.index', [
            'attendances' => $attendances,
            'filters' => $request->all(),
        ]);
    }

    public function create(): View
    {
        $members = Member::query()
            ->where('status', 'active')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        return view('employee.attendance.create', compact('members'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        $today = Carbon::today();

        $existing = Attendance::where('member_id', $validated['member_id'])
            ->whereDate('date', $today)
            ->whereNull('check_out')
            ->first();

        if ($existing) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', __('messages.attendance.already_checked_in'));
        }

        $hasActiveSubscription = Subscription::where('member_id', $validated['member_id'])
            ->currentlyActive()
            ->exists();

        if (!$hasActiveSubscription) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', __('messages.attendance.no_active_subscription'));
        }

        Attendance::create([
            'member_id' => $validated['member_id'],
            'date' => $today,
            'check_in' => Carbon::now()->format('H:i:s'),
            'notes' => $validated['notes'] ?? null,
        ]);

        logActivity('check_in', "تم تسجيل دخول العضو رقم: {$validated['member_id']}");

        return redirect()
            ->route('employee.attendances.index')
            ->with('success', __('messages.attendance.check_in_success'));
    }

    public function checkOut(Attendance $attendance): RedirectResponse
    {
        if ($attendance->check_out) {
            return redirect()
                ->back()
                ->with('error', __('messages.attendance.already_checked_out'));
        }

        $attendance->update([
            'check_out' => Carbon::now()->format('H:i:s'),
        ]);

        logActivity('check_out', "تم تسجيل خروج العضو رقم: {$attendance->member_id}");

        return redirect()
            ->route('employee.attendances.index')
            ->with('success', __('messages.attendance.check_out_success'));
    }
}
