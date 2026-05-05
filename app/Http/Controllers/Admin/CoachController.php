<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Coach;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Exports\CoachesExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Mpdf\Mpdf;

class CoachController extends Controller
{
    /**
     * Display a listing of the coaches.
     */
    public function index(Request $request)
    {
        $keyword   = $request->input('keyword');
        $status    = $request->input('status');
        $specialty = $request->input('specialty');

        $coaches = Coach::query()
            ->when($keyword, function ($q) use ($keyword) {
                $q->where('first_name', 'like', "%{$keyword}%")
                  ->orWhere('last_name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%")
                  ->orWhere('phone', 'like', "%{$keyword}%");
            })
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->when($specialty, function ($q) use ($specialty) {
                $q->where('specialty', 'like', "%{$specialty}%");
            })
            ->latest()
            ->paginate(10);

        return view('admin.coaches.index', [
            'coaches' => $coaches,
            'filters' => $request->all()
        ]);
    }

    /**
     * Show the form for creating a new coach.
     */
    public function create()
    {
        return view('admin.coaches.create');
    }

    /**
     * Store a newly created coach.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'phone'      => 'nullable|string|max:20',
            'specialty'  => 'nullable|string|max:255',
            'status'     => 'required|in:active,inactive',
        ]);

        // كلمة مرور مؤقتة عشوائية — تُحفظ hashed فقط، وتُعرض مرة واحدة في session
        $tempPassword = Str::random(16);

        // إنشاء المستخدم
        $user = User::create([
            'name'     => $validated['first_name'].' '.$validated['last_name'],
            'email'    => $validated['email'],
            'password' => Hash::make($tempPassword),
            'status'   => $validated['status'],
        ]);

        // إعطاء دور مدرب تلقائياً
        $user->assignRole('coach');

        // إنشاء سجل المدرب
        $coach = Coach::create([
            'user_id'    => $user->id,
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'email'      => $validated['email'],
            'phone'      => $validated['phone'],
            'specialty'  => $validated['specialty'] ?? 'غير محدد',
            'status'     => $validated['status'],
        ]);

        logActivity('create_coach', "تم إضافة مدرب جديد: {$coach->first_name} {$coach->last_name}");

        return redirect()
            ->route('admin.coaches.index')
            ->with('success', __('messages.coaches.created'))
            ->with('temporary_password', $tempPassword);
    }

    /**
     * Display the specified coach.
     */
    public function show(Coach $coach)
    {
        $coach->load('user');
        return view('admin.coaches.show', compact('coach'));
    }

    /**
     * Show the form for editing the specified coach.
     */
    public function edit(Coach $coach)
    {
        $coach->load('user');
        return view('admin.coaches.edit', compact('coach'));
    }

    /**
     * Update the specified coach.
     */
    public function update(Request $request, Coach $coach)
    {
        $user = $coach->user;

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id), Rule::unique('coaches', 'email')->ignore($coach->id)],
            'phone'      => 'nullable|string|max:20',
            'specialty'  => 'nullable|string|max:255',
            'status'     => 'required|in:active,inactive',
            'password'   => ['nullable', \Illuminate\Validation\Rules\Password::defaults()],
        ]);

        // تحديث المستخدم
        $user->update([
            'name'   => $validated['first_name'].' '.$validated['last_name'],
            'email'  => $validated['email'],
            'status' => $validated['status'],
        ]);

        if (!empty($validated['password'])) {
            $user->update([
                'password' => Hash::make($validated['password']),
            ]);
        }

        // تحديث المدرب
        $coach->update([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'email'      => $validated['email'],
            'phone'      => $validated['phone'],
            'specialty'  => $validated['specialty'] ?? 'غير محدد',
            'status'     => $validated['status'],
        ]);

        logActivity('update_coach', "تم تعديل بيانات المدرب رقم: {$coach->id}");

        return redirect()
            ->route('admin.coaches.index')
            ->with('success', __('messages.coaches.updated'));
    }

    /**
     * Toggle coach status.
     */
    public function toggle(Coach $coach)
    {
        $coach->status = $coach->status === 'active' ? 'inactive' : 'active';
        $coach->save();

        if ($coach->user) {
            $coach->user->update(['status' => $coach->status]);
        }

        logActivity('toggle_coach', "تم تغيير حالة المدرب رقم: {$coach->id}");

        return redirect()
            ->route('admin.coaches.index')
            ->with('success', __('messages.coaches.status_updated'));
    }

    /**
     * Remove the specified coach.
     */
    public function destroy(Coach $coach)
    {
        DB::transaction(function () use ($coach) {
            $user = $coach->user;
            $coach->delete();
            if ($user) {
                $user->syncRoles([]);
                $user->delete();
            }
        });

        logActivity('delete_coach', "تم حذف المدرب رقم: {$coach->id}");

        return redirect()
            ->route('admin.coaches.index')
            ->with('success', __('messages.coaches.deleted'));
    }

    public function exportExcel()
    {

        logActivity(
            'export_excel',
            'تصدير قائمة المدربين بصيغة Excel'
        );

        return Excel::download(
            new CoachesExport,
            'coaches.xlsx'
        );
    }

    public function exportPdf()
    {

        logActivity(
            'export_pdf',
            'تصدير قائمة المدربين بصيغة PDF'
        );
        
        $coaches = Coach::all();
    
        $html = view('admin.coaches.pdf', compact('coaches'))->render();
    
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font' => 'cairo'
        ]);
    
        $mpdf->WriteHTML($html);
    
        return response(
            $mpdf->Output('coaches.pdf', 'S'),
            200,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="coaches.pdf"',
            ]
        );
    }
}
