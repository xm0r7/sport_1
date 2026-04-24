<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index()
    {
        $member = Member::where('user_id', Auth::id())->first();

        $attendances = $member->attendances()
            ->orderBy('date', 'desc')
            ->paginate(15);

        return view('member.attendance.index', compact('attendances'));
    }
}
