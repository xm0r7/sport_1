<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coach;
use App\Models\TrainingProgram;
use App\Models\TrainingSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingSessionController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = $request->input('keyword');
        $status = $request->input('status');
        $programId = $request->input('training_program_id');

        $sessions = TrainingSession::query()
            ->with(['trainingProgram', 'coach'])
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('title', 'like', "%{$keyword}%");
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($programId, function ($query) use ($programId) {
                $query->where('training_program_id', $programId);
            })
            ->latest('date')
            ->paginate(10);

        $programs = TrainingProgram::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.training-sessions.index', [
            'sessions' => $sessions,
            'programs' => $programs,
            'filters' => $request->all(),
        ]);
    }

    public function create(): View
    {
        $programs = TrainingProgram::query()
            ->where('status', 'active')
            ->with('members')
            ->orderBy('name')
            ->get();
        $coaches = Coach::query()->where('status', 'active')->orderBy('first_name')->get();

        return view('admin.training-sessions.create', compact('programs', 'coaches'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'training_program_id' => 'required|exists:training_programs,id',
            'coach_id' => 'required|exists:coaches,id',
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'status' => 'required|in:scheduled,completed,cancelled',
            'recurrence_pattern' => 'nullable|in:none,daily,weekly,monthly',
            'notes' => 'nullable|string|max:1000',
            'members' => 'nullable|array',
            'members.*' => 'exists:members,id',
        ]);

        $members = $validated['members'] ?? [];
        $recurrence = $validated['recurrence_pattern'] ?? 'none';
        $validated['recurrence_pattern'] = $recurrence;
        unset($validated['members']);

        $program = TrainingProgram::findOrFail($validated['training_program_id']);
        $sessionDate = \Carbon\Carbon::parse($validated['date']);

        if ($sessionDate->lt($program->start_date) || $sessionDate->gt($program->end_date)) {
            return redirect()->back()->withInput()
                ->with('error', __('messages.training_sessions.date_out_of_range', [
                    'start' => $program->start_date->format('Y-m-d'),
                    'end' => $program->end_date->format('Y-m-d'),
                ]));
        }

        $session = TrainingSession::create($validated);

        // Sync members
        $memberIds = !empty($members) ? $members : $program->members()->pluck('members.id')->toArray();
        if (!empty($memberIds)) {
            $session->members()->sync($memberIds);
        }

        // Generate recurring sessions
        if ($recurrence !== 'none') {
            $this->generateRecurringSessions($session, $program, $memberIds);
        }

        logActivity('create_training_session', "تم إنشاء جلسة تدريبية: {$session->title}");

        // Notify the coach about the new session (non-blocking)
        $coach = Coach::find($session->coach_id);
        if ($coach && $coach->user_id) {
            try {
                notify($coach->user_id, 'جلسة تدريبية جديدة', "تم تعيين جلسة تدريبية جديدة لك: {$session->title}", 'info', route('coach.sessions.index'));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $count = $recurrence !== 'none' ? $session->childSessions()->count() : 0;
        $msg = 'تم إنشاء الجلسة التدريبية بنجاح';
        if ($count > 0) {
            $msg .= " (+ {$count} جلسة متكررة)";
        }

        return redirect()
            ->route('admin.training-sessions.index')
            ->with('success', $msg);
    }

    private function generateRecurringSessions(TrainingSession $parent, TrainingProgram $program, array $memberIds): void
    {
        $currentDate = \Carbon\Carbon::parse($parent->date);
        $endDate = $program->end_date;
        $maxSessions = 100; // safety limit
        $created = 0;

        while ($created < $maxSessions) {
            $currentDate = match ($parent->recurrence_pattern) {
                'daily' => $currentDate->copy()->addDay(),
                'weekly' => $currentDate->copy()->addWeek(),
                'monthly' => $currentDate->copy()->addMonth(),
                default => null,
            };

            if (!$currentDate || $currentDate->gt($endDate)) {
                break;
            }

            $child = TrainingSession::create([
                'title' => $parent->title,
                'training_program_id' => $parent->training_program_id,
                'coach_id' => $parent->coach_id,
                'date' => $currentDate->toDateString(),
                'start_time' => $parent->start_time,
                'end_time' => $parent->end_time,
                'status' => 'scheduled',
                'recurrence_pattern' => $parent->recurrence_pattern,
                'parent_session_id' => $parent->id,
                'notes' => $parent->notes,
            ]);

            if (!empty($memberIds)) {
                $child->members()->sync($memberIds);
            }

            $created++;
        }
    }

    public function show(TrainingSession $trainingSession): View
    {
        $trainingSession->load(['trainingProgram', 'coach', 'members']);

        return view('admin.training-sessions.show', compact('trainingSession'));
    }

    public function edit(TrainingSession $trainingSession): View
    {
        $trainingSession->load('members');
        $programs = TrainingProgram::query()->with('members')->orderBy('name')->get();
        $coaches = Coach::query()->where('status', 'active')->orderBy('first_name')->get();

        return view('admin.training-sessions.edit', compact('trainingSession', 'programs', 'coaches'));
    }

    public function update(Request $request, TrainingSession $trainingSession): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'training_program_id' => 'required|exists:training_programs,id',
            'coach_id' => 'required|exists:coaches,id',
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'status' => 'required|in:scheduled,completed,cancelled',
            'notes' => 'nullable|string|max:1000',
            'members' => 'nullable|array',
            'members.*' => 'exists:members,id',
        ]);

        $members = $validated['members'] ?? [];
        unset($validated['members']);

        $program = TrainingProgram::findOrFail($validated['training_program_id']);
        $sessionDate = \Carbon\Carbon::parse($validated['date']);

        if ($sessionDate->lt($program->start_date) || $sessionDate->gt($program->end_date)) {
            return redirect()->back()->withInput()
                ->with('error', __('messages.training_sessions.date_out_of_range', [
                    'start' => $program->start_date->format('Y-m-d'),
                    'end' => $program->end_date->format('Y-m-d'),
                ]));
        }

        $trainingSession->update($validated);
        $trainingSession->members()->sync($members);

        logActivity('update_training_session', "تم تعديل الجلسة التدريبية: {$trainingSession->title}");

        return redirect()
            ->route('admin.training-sessions.index')
            ->with('success', __('messages.training_sessions.updated'));
    }

    public function destroy(TrainingSession $trainingSession): RedirectResponse
    {
        $title = $trainingSession->title;
        $trainingSession->delete();

        logActivity('delete_training_session', "تم حذف الجلسة التدريبية: {$title}");

        return redirect()
            ->route('admin.training-sessions.index')
            ->with('success', __('messages.training_sessions.deleted'));
    }
}
