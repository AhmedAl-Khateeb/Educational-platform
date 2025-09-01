<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\AdminLoginRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Mail\OTPEmail;
use App\Models\Admin;
use App\Models\Otp;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function login(AdminLoginRequest $request)
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::guard('admin')->attempt($credentials, $remember)) {
            return redirect()->route('admin.home.index')
                ->with('success', 'تم تسجيل الدخول بنجاح');
        }

        return back()->withErrors(['email' => 'بيانات الدخول غير صحيحة.'])
            ->withInput($request->only('email'));
    }


    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    public function forgetPassword(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'email' => 'required|email',
        ]);
        $user = Admin::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'البريد الإلكتروني غير صحيح.'])->withInput();
        }
        $code = mt_rand(1000, 9999);
        Otp::updateOrCreate(
            ['email' => $request->email],
            [
                'code' => $code,
                'expire_at' => now()->addHours(2),
            ]
        );
        Mail::to($request->email)->send(new OTPEmail($code));
        return redirect()->route('password.check.code.form', ['email' => $request->email]);
    }

    public function showForgetPasswordEmailForm()
    {
        return view('admin.auth.forget-password-email');
    }


    public function forgotPasswordForm(Request $request)
    {
        $email = $request->email;
        $otp = Otp::where('email', $email)->latest()->first()->code ?? null;

        return view('email.otp', compact('otp', 'email'));
    }


    public function verifyCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|digits:4',
        ]);
        $otp = Otp::where('email', $request->email)->first();
        if (!$otp || $otp->expire_at < Carbon::now()) {
            return redirect()
                ->route('password.check.code.form')
                ->withErrors(['code' => 'انتهت صلاحية الكود. يرجى طلب كود جديد.'])
                ->with('email', $request->email);
        }
        if ($otp->code !== $request->code) {
            return back()->withErrors(['code' => 'الكود غير صحيح.']);
        }
        $otp->delete();
        return redirect()->route('password.reset.form', ['email' => $request->email]);
    }




    public function resetPasswordForm(Request $request)
    {
        $email = $request->email;
        return view('Admin.auth.reset-password', compact('email'));
    }


    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:admins,email',
            'password' => 'required|string|min:6|confirmed',
        ]);
        $user = Admin::where('email', $request->email)->first();
        $user->password = bcrypt($request->password);
        $user->save();
        return redirect()->route('admin.login')->with('success', 'تم تعيين كلمة المرور الجديدة. يمكنك تسجيل الدخول الآن.');
    }
}
