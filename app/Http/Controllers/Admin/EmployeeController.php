<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Exports\EmployeesExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Mpdf\Mpdf;



class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $keyword  = $request->input('keyword');
        $status   = $request->input('status');
        $role     = $request->input('role');
        $position = $request->input('position');
        $salary_from = $request->input('salary_from');
        $salary_to   = $request->input('salary_to');
    
        $employees = Employee::query()
            ->when($keyword, function ($q) use ($keyword) {
                $q->where('first_name', 'like', "%{$keyword}%")
                  ->orWhere('last_name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%")
                  ->orWhere('phone', 'like', "%{$keyword}%");
            })
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->when($position, function ($q) use ($position) {
                $q->where('position', 'like', "%{$position}%");
            })
            ->when($role, function ($q) use ($role) {
                $q->whereHas('user.roles', function ($r) use ($role) {
                    $r->where('name', $role);
                });
            })
            ->when($salary_from, function ($q) use ($salary_from) {
                $q->where('salary', '>=', $salary_from);
            })
            ->when($salary_to, function ($q) use ($salary_to) {
                $q->where('salary', '<=', $salary_to);
            })
            ->latest()
            ->paginate(10);
    
        return view('admin.employees.index', [
            'employees' => $employees,
            'filters'   => $request->all()
        ]);
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.employees.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'phone'      => 'nullable|string|max:20',
            'position'   => 'nullable|string|max:255',
            'salary'     => 'nullable|numeric|min:0',
            'status'     => 'required|in:active,inactive',
        ]);

        // كلمة سر مؤقتة قوية للموظف
        $tempPassword = Str::random(16);

        // إنشاء User
        $user = User::create([
            'name'     => $validated['first_name'] . ' ' . $validated['last_name'],
            'email'    => $validated['email'],
            'password' => Hash::make($tempPassword),
            'status'   => $validated['status'],
        ]);

        // تخصيص الدور للموظف
        $user->assignRole('employee');

        // إنشاء Employee وربطه بالمستخدم
        $employee = Employee::create([
            'user_id'    => $user->id,
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'email'      => $validated['email'],
            'phone'      => $validated['phone'],
            'position'   => $validated['position'],
            'salary'     => $validated['salary'],
            'status'     => $validated['status'],
        ]);

        logActivity('create_employee', "تم إنشاء موظف جديد: {$employee->first_name} {$employee->last_name}");

        return redirect()
            ->route('admin.employees.index')
            ->with('success', __('messages.employees.created'))
            ->with('temporary_password', $tempPassword);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        $employee->load('user');
        return view('admin.employees.edit', compact('employee'));
    }

    public function show(Employee $employee)
    {
        $employee->load('user');
        return view('admin.employees.show', compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $user = $employee->user;

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email,' . $user->id,
            'phone'      => 'nullable|string|max:20',
            'position'   => 'nullable|string|max:255',
            'salary'     => 'nullable|numeric|min:0',
            'status'     => 'required|in:active,inactive',
            'password'   => ['nullable', \Illuminate\Validation\Rules\Password::defaults()],
        ]);

        // تحديث بيانات المستخدم
        $user->update([
            'name'   => $validated['first_name'] . ' ' . $validated['last_name'],
            'email'  => $validated['email'],
            'status' => $validated['status'],
        ]);

        // تحديث كلمة المرور إذا تم كتابتها
        if (!empty($validated['password'])) {
            $user->update([
                'password' => Hash::make($validated['password']),
            ]);
        }

        // تحديث بيانات الموظف
        $employee->update([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'email'      => $validated['email'],
            'phone'      => $validated['phone'],
            'position'   => $validated['position'],
            'salary'     => $validated['salary'],
            'status'     => $validated['status'],
        ]);

        logActivity('update_employee', "تم تعديل بيانات الموظف رقم: {$employee->id}");

        return redirect()
            ->route('admin.employees.index')
            ->with('success', __('messages.employees.updated'));
    }

    public function toggle(Employee $employee)
    {
        $employee->status = $employee->status === 'active' ? 'inactive' : 'active';
        $employee->save();

        if ($employee->user) {
            $employee->user->update(['status' => $employee->status]);
        }

        logActivity('toggle_employee', "تم تغيير حالة الموظف رقم: {$employee->id}");

        return redirect()
            ->route('admin.employees.index')
            ->with('success', __('messages.employees.status_updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $user = $employee->user;

        $employee->delete();

        if ($user) {
            $user->syncRoles([]);
            $user->delete();
        }

        logActivity('delete_employee', "تم حذف الموظف رقم: {$employee->id}");

        return redirect()
            ->route('admin.employees.index')
            ->with('success', __('messages.employees.deleted'));
    }


    public function exportExcel()
    {

        logActivity(
            'export_excel',
            'تصدير قائمة الموظفين بصيغة Excel'
        );

        return Excel::download(
             new EmployeesExport,
             'employees.xlsx'
    );
    }

    public function exportPdf()
    {

        logActivity(
            'export_pdf',
            'تصدير قائمة الموظفين بصيغة PDF'
        );

        $employees = Employee::all();
    
        $html = view('admin.employees.pdf', compact('employees'))->render();
    
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'directionality' => 'rtl',
            'default_font' => 'cairo'
        ]);
    
        $mpdf->WriteHTML($html);
        return response($mpdf->Output('employees.pdf', 'S'))
            ->header('Content-Type', 'application/pdf');
    }
    

}
