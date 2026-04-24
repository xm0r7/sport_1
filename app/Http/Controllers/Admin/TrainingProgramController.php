<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coach;
use App\Models\Member;
use App\Models\TrainingProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingProgramController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = $request->input('keyword');
        $status = $request->input('status');

        $programs = TrainingProgram::query()
            ->with('coach')
            ->withCount('members')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('name', 'like', "%{$keyword}%")
                    ->orWhereHas('coach', function ($q) use ($keyword) {
                        $q->where('first_name', 'like', "%{$keyword}%")
                            ->orWhere('last_name', 'like', "%{$keyword}%");
                    });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10);

        return view('admin.training-programs.index', [
            'programs' => $programs,
            'filters' => $request->all(),
        ]);
    }

    public function create(): View
    {
        $coaches = Coach::query()->where('status', 'active')->orderBy('first_name')->get();
        $members = Member::query()->where('status', 'active')->orderBy('first_name')->get();

        return view('admin.training-programs.create', compact('coaches', 'members'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'coach_id' => 'required|exists:coaches,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'max_members' => 'nullable|integer|min:1',
            'status' => 'required|in:active,completed,cancelled',
            'members' => 'nullable|array',
            'members.*' => 'exists:members,id',
        ]);

        $members = $validated['members'] ?? [];
        unset($validated['members']);

        if (isset($validated['max_members']) && count($members) > $validated['max_members']) {
            return redirect()->back()->withInput()
                ->with('error', __('messages.training_programs.members_exceed_capacity'));
        }

        $program = TrainingProgram::create($validated);
        $program->members()->sync($members);

        logActivity('create_training_program', "تم إنشاء برنامج تدريبي: {$program->name}");

        return redirect()
            ->route('admin.training-programs.index')
            ->with('success', __('messages.training_programs.created'));
    }

    public function show(TrainingProgram $trainingProgram): View
    {
        $trainingProgram->load(['coach', 'members', 'sessions.coach']);

        return view('admin.training-programs.show', compact('trainingProgram'));
    }

    public function edit(TrainingProgram $trainingProgram): View
    {
        $trainingProgram->load('members');
        $coaches = Coach::query()->where('status', 'active')->orderBy('first_name')->get();
        $members = Member::query()->where('status', 'active')->orderBy('first_name')->get();

        return view('admin.training-programs.edit', compact('trainingProgram', 'coaches', 'members'));
    }

    public function update(Request $request, TrainingProgram $trainingProgram): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'coach_id' => 'required|exists:coaches,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'max_members' => 'nullable|integer|min:1',
            'status' => 'required|in:active,completed,cancelled',
            'members' => 'nullable|array',
            'members.*' => 'exists:members,id',
        ]);

        $members = $validated['members'] ?? [];
        unset($validated['members']);

        if (isset($validated['max_members']) && count($members) > $validated['max_members']) {
            return redirect()->back()->withInput()
                ->with('error', __('messages.training_programs.members_exceed_capacity'));
        }

        $trainingProgram->update($validated);
        $trainingProgram->members()->sync($members);

        logActivity('update_training_program', "تم تعديل البرنامج التدريبي: {$trainingProgram->name}");

        return redirect()
            ->route('admin.training-programs.index')
            ->with('success', __('messages.training_programs.updated'));
    }

    public function destroy(TrainingProgram $trainingProgram): RedirectResponse
    {
        $name = $trainingProgram->name;
        $trainingProgram->delete();

        logActivity('delete_training_program', "تم حذف البرنامج التدريبي: {$name}");

        return redirect()
            ->route('admin.training-programs.index')
            ->with('success', __('messages.training_programs.deleted'));
    }
}
