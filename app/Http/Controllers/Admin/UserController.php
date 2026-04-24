<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Employee;
use App\Models\Coach;
use App\Models\Member;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        $status = $request->input('status');
        $role = $request->input('role');
        $created_from = $request->input('created_from');
        $created_to = $request->input('created_to');
    
        $users = User::query()
            ->when($keyword, function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%");
            })
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->when($role, function ($q) use ($role) {
                $q->whereHas('roles', function ($qr) use ($role) {
                    $qr->where('name', $role);
                });
            })
            ->when($created_from, function ($q) use ($created_from) {
                $q->whereDate('created_at', '>=', $created_from);
            })
            ->when($created_to, function ($q) use ($created_to) {
                $q->whereDate('created_at', '<=', $created_to);
            })
            ->latest()
            ->paginate(10);
    
        return view('admin.users.index', [
            'users' => $users,
            'filters' => $request->all()
        ]);
    }
    

    /**
     * Show create user page.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a new user.
     */
    public function store(Request $request)
    {
        
        // Validate data
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'password'  => ['required', 'confirmed', Password::defaults()],
            'role'      => 'required|string|in:admin,employee,coach,member',
            
        ]);

        // Create the User
        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Assign role
        $user->assignRole($validated['role']);

        if ($validated['role'] === 'coach') {
            Coach::create([
                'user_id'    => $user->id,
                'first_name' => $validated['name'], // مؤقت
                'last_name'  => '—',
                'email'      => $user->email,
                'phone'      => null,
                'specialty' => 'غير محدد',
                'status'     => 'active',
            ]);
        }

        /**
         * If role = employee → Create Employee record automatically
         */
        if ($validated['role'] === 'employee') {
            Employee::create([
                'user_id'    => $user->id,
                'first_name' => $validated['name'],
                'last_name'  => '—',
                'email'      => $user->email,
                'phone'      => null,
                'position'   => null,
                'salary'     => 0,
                'status'     => 'active',
            ]);
        }

        if ($validated['role'] === 'member') {
            Member::create([
                'user_id'    => $user->id,
                'first_name' => $validated['name'],
                'last_name'  => '—',
                'email'      => $user->email,
                'phone'      => null,
                'status'     => 'active',
            ]);
        }

        return redirect()->route('admin.users.index')
                         ->with('success', __('messages.users.created'));
    }

    /**
     * Edit page.
     */
    public function edit($id)
    {
        $user = User::with(['employee', 'coach', 'member'])->findOrFail($id);

        // Get only the roles we want to allow
        $roles = ['admin', 'employee', 'coach', 'member'];

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.show', compact('user'));
    }


    /**
     * Update user.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => "required|email|unique:users,email,$id",
            'password'  => ['nullable', 'confirmed', Password::defaults()],
            'role'      => 'required|string|in:admin,employee,coach,member',
        ]);

        // Check if user is trying to change role and has existing Employee or Coach record
        $currentRole = $user->roles->first()?->name;
        $newRole = $validated['role'];
        
        if ($currentRole !== $newRole) {
            // Check if user has Employee, Coach, or Member record
            $hasEmployee = $user->employee()->exists();
            $hasCoach = $user->coach()->exists();
            $hasMember = $user->member()->exists();
            
            if ($hasEmployee || $hasCoach || $hasMember) {
                return back()->withErrors([
                    'role' => 'لا يمكن تغيير دور المستخدم لأنه مرتبط بكيان وظيفي (موظف أو مدرب أو عضو).'
                ])->withInput();
            }
        }

        // Update user
        $user->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ]);

        // Update password if provided
        if (!empty($validated['password'])) {
            $user->update([
                'password' => Hash::make($validated['password']),
            ]);
        }

        // Sync role (only if validation passed)
        $user->syncRoles([$validated['role']]);

        return redirect()->route('admin.users.index')
                         ->with('success', __('messages.users.updated'));
    }

    /**
     * Delete user.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Delete linked records if they exist
        if ($user->employee) {
            $user->employee->delete();
        }
        if ($user->coach) {
            $user->coach->delete();
        }
        if ($user->member) {
            $user->member->delete();
        }

        // Delete user
        $user->delete();

        return redirect()->route('admin.users.index')
                         ->with('success', __('messages.users.deleted'));
    }
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        // إذا الحالة active → يا بتصير inactive
        // إذا inactive → يا بتصير active
        $user->status = $user->status === 'active' ? 'inactive' : 'active';
        $user->save();

        return redirect()->route('admin.users.index')
                     ->with('success', __('messages.users.status_updated'));
    }

}
