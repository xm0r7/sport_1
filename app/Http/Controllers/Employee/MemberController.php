<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        $status = $request->input('status');

        $members = Member::query()
            ->when($keyword, function ($q) use ($keyword) {
                $q->where('first_name', 'like', "%{$keyword}%")
                  ->orWhere('last_name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%")
                  ->orWhere('phone', 'like', "%{$keyword}%");
            })
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->latest()
            ->paginate(10);

        return view('employee.members.index', [
            'members' => $members,
            'filters' => $request->all(),
        ]);
    }

    public function create()
    {
        return view('employee.members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'       => 'required|string|max:255',
            'last_name'        => 'required|string|max:255',
            'email'            => 'required|email|unique:members,email|unique:users,email',
            'phone'            => 'nullable|string|max:20',
            'date_of_birth'    => 'nullable|date|before_or_equal:today',
            'gender'           => 'nullable|in:male,female',
            'address'          => 'nullable|string|max:500',
            'emergency_contact'=> 'nullable|string|max:255',
            'emergency_phone'  => 'nullable|string|max:20',
            'status'           => 'required|in:active,inactive',
        ]);

        $user = User::create([
            'name'     => $validated['first_name'] . ' ' . $validated['last_name'],
            'email'    => $validated['email'],
            'password' => Hash::make('password123'),
            'status'   => $validated['status'] === 'active' ? 'active' : 'inactive',
        ]);
        $user->assignRole('member');

        $member = Member::create(array_merge($validated, ['user_id' => $user->id]));

        logActivity('create_member', "تم إنشاء عضو جديد: {$member->first_name} {$member->last_name}");

        return redirect()
            ->route('employee.members.index')
            ->with('success', __('messages.members.created'));
    }

    public function show(Member $member)
    {
        $member->load('user');
        return view('employee.members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        $member->load('user');
        return view('employee.members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $user = $member->user;

        $validated = $request->validate([
            'first_name'       => 'required|string|max:255',
            'last_name'        => 'required|string|max:255',
            'email'            => 'required|email|unique:members,email,' . $member->id . '|unique:users,email,' . ($member->user_id ?? 'NULL'),
            'phone'            => 'nullable|string|max:20',
            'date_of_birth'    => 'nullable|date|before_or_equal:today',
            'gender'           => 'nullable|in:male,female',
            'address'          => 'nullable|string|max:500',
            'emergency_contact'=> 'nullable|string|max:255',
            'emergency_phone'  => 'nullable|string|max:20',
            'status'           => 'required|in:active,inactive',
        ]);

        if ($user) {
            $user->update([
                'name'  => $validated['first_name'] . ' ' . $validated['last_name'],
                'email' => $validated['email'],
                'status' => $validated['status'] === 'active' ? 'active' : 'inactive',
            ]);
        }

        $member->update($validated);

        logActivity('update_member', "تم تعديل بيانات العضو رقم: {$member->id}");

        return redirect()
            ->route('employee.members.index')
            ->with('success', __('messages.members.updated'));
    }
}
