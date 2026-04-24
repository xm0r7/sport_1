<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\TrainingProgram;
use Illuminate\Support\Facades\Auth;

class ProgramController extends Controller
{
    public function index()
    {
        $member = Member::where('user_id', Auth::id())->first();

        $programs = $member->trainingPrograms()
            ->with('coach', 'sessions')
            ->orderBy('start_date', 'desc')
            ->paginate(10);

        return view('member.programs.index', compact('programs'));
    }

    public function show(TrainingProgram $program)
    {
        $member = Member::where('user_id', Auth::id())->first();

        abort_unless($program->members()->where('member_id', $member->id)->exists(), 403);

        $program->load('coach', 'sessions');

        return view('member.programs.show', compact('program'));
    }
}
