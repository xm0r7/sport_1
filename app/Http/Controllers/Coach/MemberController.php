<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Coach;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $coach = Coach::where('user_id', Auth::id())->first();

        $memberIds = \DB::table('program_member')
            ->join('training_programs', 'program_member.training_program_id', '=', 'training_programs.id')
            ->where('training_programs.coach_id', $coach->id)
            ->pluck('program_member.member_id')
            ->unique();

        $query = Member::whereIn('id', $memberIds);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $members = $query->orderBy('first_name')->paginate(15)->withQueryString();

        return view('coach.members.index', compact('members'));
    }

    public function show(Member $member)
    {
        $coach = Coach::where('user_id', Auth::id())->first();

        // Verify this member belongs to coach's programs
        $isMine = \DB::table('program_member')
            ->join('training_programs', 'program_member.training_program_id', '=', 'training_programs.id')
            ->where('training_programs.coach_id', $coach->id)
            ->where('program_member.member_id', $member->id)
            ->exists();

        abort_unless($isMine, 403);

        $programs = $member->trainingPrograms()
            ->where('coach_id', $coach->id)
            ->get();

        $sessions = $member->trainingSessions()
            ->where('coach_id', $coach->id)
            ->orderBy('date', 'desc')
            ->get();

        return view('coach.members.show', compact('member', 'programs', 'sessions'));
    }
}
