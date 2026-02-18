<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Auth\Events\Registered;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.Login');
    }

    protected function passwordRules()
    {
        return ['required', 'string', 'min:8'];
    }

    public function login(Request $request)
    {
        $request->validate([
            'role' => 'required|in:user,admin,fakultas,departemen',
            'password' => 'required|string',
            'captcha' => 'required|captcha',
            'username' => 'nullable|required_if:role,admin,fakultas,departemen|string',
            'email' => 'nullable|required_if:role,user|email',
        ], [
            'captcha.captcha' => 'Captcha salah, silakan coba lagi.',
        ]);

        $role = $request->input('role');

        $credentials = $request->only('password');

        if (in_array($role, ['admin', 'fakultas', 'departemen'])) {
            $credentials['username'] = $request->input('username');
        } else {
            $credentials['email'] = $request->input('email');
        }

        $credentials['role'] = $role;

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended("/$role/dashboard");
        }

        // Check if user exists to differentiate wrong password error
        if (in_array($role, ['admin', 'fakultas', 'departemen'])) {
            $user = \App\Models\User::where('username', $request->input('username'))->where('role', $role)->first();
        } else {
            $user = \App\Models\User::where('email', $request->input('email'))->where('role', $role)->first();
        }

        if ($user && !\Illuminate\Support\Facades\Hash::check($request->input('password'), $user->password)) {
            return back()->withErrors([
                'password' => 'Password salah. Silakan coba lagi.',
            ])->withInput();
        }

        return back()->withErrors([
            'login' => 'Login gagal. Periksa kembali data Anda.',
        ])->withInput();
    }

    public function showRegisterForm()
    {
        return view('auth.Register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'role' => 'required|in:user,admin,fakultas,departemen',
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:100|unique:users,username',
            'email' => [
                'required',
                'email',
                'unique:users,email',
                // Validasi tambahan untuk mahasiswa
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->role === 'user' && !preg_match('/^[a-z0-9._%+-]+@student\.ipb\.ac\.id$/', $value)) {
                        $fail('Email mahasiswa harus menggunakan email @student.ipb.ac.id');
                    }
                },
            ],
            'password' => 'required|string|confirmed|min:8',
            'captcha' => 'required|captcha',
        ]);

        $user = User::create([
            'role' => $request->role,
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));
        auth()->login($user);

        return redirect($this->redirectToRoleDashboard($user->role));
    }

    protected function redirectToRoleDashboard($role)
    {
        switch ($role) {
            case 'admin':
                return '/admin/dashboard';
            case 'fakultas':
                return '/fakultas/dashboard';
            case 'departemen':
                return '/departemen/dashboard';
            case 'user':
            default:
                return '/user/dashboard';
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
