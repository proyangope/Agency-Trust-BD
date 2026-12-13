<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->route(Auth::user()->role === 'AGENCY' ? 'agency.dashboard' : 'dashboard');
        }

        return back()->withErrors(['email' => 'The credentials do not match our records.']);
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'role' => ['required', 'in:STUDENT,WORKER,AGENCY'],
            'agency_name' => ['nullable', 'required_if:role,AGENCY', 'string', 'max:255'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
        ]);

        if ($data['role'] === 'STUDENT') {
            $user->studentProfile()->create();
        } elseif ($data['role'] === 'WORKER') {
            $user->workerProfile()->create();
        } else {
            $agencyName = $data['agency_name'];
            Agency::create([
                'user_id' => $user->id,
                'agency_name' => $agencyName,
                'slug' => Str::slug($agencyName).'-'.Str::lower(Str::random(5)),
                'phone' => $data['phone'],
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($data['role'] === 'AGENCY' ? 'agency.dashboard' : 'dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function adminLoginForm()
    {
        return view('auth.admin-login');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        if (Auth::attempt($credentials) && Auth::user()->role === 'ADMIN') {
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }
        Auth::logout();

        return back()->withErrors(['email' => 'Invalid administrator credentials.']);
    }
}
