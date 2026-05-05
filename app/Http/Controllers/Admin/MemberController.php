<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Member;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Exports\MembersExport;
use Maatwebsite\Excel\Facades\Excel;
use Mpdf\Mpdf;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        $status  = $request->input('status');
        $gender  = $request->input('gender');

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
            ->when($gender, function ($q) use ($gender) {
                $q->where('gender', $gender);
            })
            ->latest()
            ->paginate(10);

        return view('admin.members.index', [
            'members' => $members,
            'filters' => $request->all(),
        ]);
    }

    public function create()
    {
        return view('admin.members.create');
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
            'status'           => 'required|in:active,inactive,suspended',
        ]);

        // إنشاء حساب مستخدم للعضو — كلمة المرور تُحفظ hashed فقط، وتُعرض مرة واحدة في session
        $tempPassword = Str::random(16);

        $userStatus = match($validated['status']) {
            'active'    => 'active',
            'suspended' => 'suspended',
            default     => 'inactive',
        };

        $user = User::create([
            'name'     => $validated['first_name'] . ' ' . $validated['last_name'],
            'email'    => $validated['email'],
            'password' => Hash::make($tempPassword),
            'status'   => $userStatus,
        ]);
        $user->assignRole('member');

        $member = Member::create(array_merge($validated, ['user_id' => $user->id]));

        logActivity('create_member', "تم إنشاء عضو جديد: {$member->first_name} {$member->last_name}");

        return redirect()
            ->route('admin.members.index')
            ->with('success', __('messages.members.created'))
            ->with('temporary_password', $tempPassword);
    }

    public function show(Member $member)
    {
        $member->load('user');
        return view('admin.members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        $member->load('user');
        return view('admin.members.edit', compact('member'));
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
            'status'           => 'required|in:active,inactive,suspended',
        ]);

        $userStatus = match($validated['status']) {
            'active'    => 'active',
            'suspended' => 'suspended',
            default     => 'inactive',
        };

        if ($user) {
            $user->update([
                'name'  => $validated['first_name'] . ' ' . $validated['last_name'],
                'email' => $validated['email'],
                'status' => $userStatus,
            ]);
        }

        $member->update($validated);

        logActivity('update_member', "تم تعديل بيانات العضو رقم: {$member->id}");

        return redirect()
            ->route('admin.members.index')
            ->with('success', __('messages.members.updated'));
    }

    public function toggle(Member $member)
    {
        $member->status = $member->status === 'active' ? 'inactive' : 'active';
        $member->save();

        if ($member->user) {
            $member->user->update([
                'status' => $member->status === 'active' ? 'active' : 'inactive',
            ]);
        }

        logActivity('toggle_member', "تم تغيير حالة العضو رقم: {$member->id}");

        return redirect()
            ->route('admin.members.index')
            ->with('success', __('messages.members.status_updated'));
    }

    public function destroy(Member $member)
    {
        $user = $member->user;

        $member->delete();

        if ($user) {
            $user->syncRoles([]);
            $user->delete();
        }

        logActivity('delete_member', "تم حذف العضو رقم: {$member->id}");

        return redirect()
            ->route('admin.members.index')
            ->with('success', __('messages.members.deleted'));
    }

    public function exportExcel()
    {
        logActivity('export_excel', 'تصدير قائمة الأعضاء بصيغة Excel');

        return Excel::download(new MembersExport, 'members.xlsx');
    }

    public function exportPdf()
    {
        logActivity('export_pdf', 'تصدير قائمة الأعضاء بصيغة PDF');

        $members = Member::all();

        $html = view('admin.members.pdf', compact('members'))->render();

        $mpdf = new Mpdf([
            'mode'           => 'utf-8',
            'format'         => 'A4-L',
            'directionality' => 'rtl',
            'default_font'   => 'cairo',
        ]);

        $mpdf->WriteHTML($html);

        return response($mpdf->Output('members.pdf', 'S'))
            ->header('Content-Type', 'application/pdf');
    }
}
