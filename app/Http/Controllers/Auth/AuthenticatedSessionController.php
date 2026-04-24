<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */

     public function create(): View
     {
         return view('auth.login');
     }

     
    public function store(LoginRequest $request): RedirectResponse
    {
        // اجلب المستخدم حسب الإيميل
        $user = \App\Models\User::where('email', $request->email)->first();
    
        // إذا المستخدم موجود لكن حسابه موقوف
        if ($user && $user->status === 'inactive') {
            return back()->withErrors([
                'email' => 'حسابك موقوف، الرجاء مراجعة الإدارة.',
            ]);
        }

        // إذا الحساب مقفل مؤقتاً
        if ($user && $user->isLocked()) {
            return back()->withErrors([
                'email' => 'الحساب مقفل مؤقتاً بسبب محاولات دخول فاشلة. حاول لاحقاً.',
            ]);
        }
    
        // الآن نسمح بتسجيل الدخول
        $request->authenticate();
    
        $request->session()->regenerate();
    
        if ($user->hasRole('admin')) {
            logActivity('login', 'تسجيل دخول ناجح');
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('employee')) {
            logActivity('login', 'تسجيل دخول ناجح');
            return redirect()->route('employee.dashboard');
        }

        if ($user->hasRole('coach')) {
            logActivity('login', 'تسجيل دخول ناجح');
            return redirect()->route('coach.dashboard');
        }

        if ($user->hasRole('member')) {
            logActivity('login', 'تسجيل دخول ناجح');
            return redirect()->route('member.dashboard');
        }

        logActivity('login', 'تسجيل دخول ناجح');

        
        return redirect()->route('dashboard');
    }
    

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        logActivity('logout', 'تسجيل خروج');

        return redirect('/');
    }
}
