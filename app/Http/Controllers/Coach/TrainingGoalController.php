<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Coach;
use App\Models\Member;
use App\Models\TrainingGoal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrainingGoalController extends Controller
{
    private function getCoach(): Coach
    {
        return Coach::where('user_id', Auth::id())->first();
    }

    private function verifyMemberBelongsToCoach(Coach $coach, Member $member): void
    {
        $isMine = \DB::table('program_member')
            ->join('training_programs', 'program_member.training_program_id', '=', 'training_programs.id')
            ->where('training_programs.coach_id', $coach->id)
            ->where('program_member.member_id', $member->id)
            ->exists();
        abort_unless($isMine, 403);
    }

    public function index(Member $member)
    {
        $coach = $this->getCoach();
        $this->verifyMemberBelongsToCoach($coach, $member);

        $goals = TrainingGoal::where('member_id', $member->id)
            ->orderByRaw("FIELD(status, 'active', 'achieved', 'cancelled')")
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('coach.training_goals.index', compact('member', 'goals'));
    }

    public function create(Member $member)
    {
        $coach = $this->getCoach();
        $this->verifyMemberBelongsToCoach($coach, $member);

        return view('coach.training_goals.create', compact('member'));
    }

    public function store(Request $request, Member $member)
    {
        $coach = $this->getCoach();
        $this->verifyMemberBelongsToCoach($coach, $member);

        $validated = $request->validate([
            'type' => 'required|in:weight_loss,muscle_gain,target_weight,endurance,flexibility,other',
            'title' => 'required|string|max:255',
            'target_value' => 'nullable|numeric|min:0',
            'current_value' => 'nullable|numeric|min:0',
            'unit' => 'nullable|string|max:20',
            'target_date' => 'nullable|date|after:today',
            'notes' => 'nullable|string|max:1000',
        ]);

        $validated['member_id'] = $member->id;
        $validated['coach_id'] = $coach->id;
        $validated['status'] = 'active';

        TrainingGoal::create($validated);

        return redirect()
            ->route('coach.members.goals.index', $member)
            ->with('success', __('messages.goals.created'));
    }

    public function edit(TrainingGoal $goal)
    {
        $coach = $this->getCoach();
        abort_unless($goal->coach_id === $coach->id, 403);

        $member = $goal->member;

        return view('coach.training_goals.edit', compact('member', 'goal'));
    }

    public function update(Request $request, TrainingGoal $goal)
    {
        $coach = $this->getCoach();
        abort_unless($goal->coach_id === $coach->id, 403);

        $validated = $request->validate([
            'type' => 'required|in:weight_loss,muscle_gain,target_weight,endurance,flexibility,other',
            'title' => 'required|string|max:255',
            'target_value' => 'nullable|numeric|min:0',
            'current_value' => 'nullable|numeric|min:0',
            'unit' => 'nullable|string|max:20',
            'target_date' => 'nullable|date',
            'status' => 'required|in:active,achieved,cancelled',
            'notes' => 'nullable|string|max:1000',
        ]);

        $goal->update($validated);

        return redirect()
            ->route('coach.members.goals.index', $goal->member)
            ->with('success', __('messages.goals.updated'));
    }
}
