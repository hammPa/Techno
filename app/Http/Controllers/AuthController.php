<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Register
    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'],
            'role' => ['required', 'in:client,mua'],
            'password' => ['required', 'min:8', 'confirmed'],
            'terms' => ['required', 'accepted'],
        ], [
            'terms.required' => 'Anda harus menyetujui Syarat & Ketentuan serta Kebijakan Privasi.',
            'terms.accepted' => 'Anda harus menyetujui Syarat & Ketentuan serta Kebijakan Privasi.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'terms_accepted_at' => now(),
        ]);

        // Event ini yang memicu Laravel menulis email verifikasi ke laravel.log
        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('verification.notice')->with('ga_event', [
            'name' => 'sign_up',
            'params' => ['method' => 'email', 'role' => $validated['role']],
        ]);
    }

    // Login
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // jika blm verif
            if (! $request->user()->hasVerifiedEmail()) {
                return redirect()->route('verification.notice')->with('ga_event', [
                    'name' => 'login',
                    'params' => ['method' => 'email', 'role' => $request->user()->role],
                ]);
            }

            return redirect()->intended(route('dashboard'))->with('ga_event', [
                'name' => 'login',
                'params' => ['method' => 'email', 'role' => $request->user()->role],
            ]);
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // Email Verification Handlers
    public function verifyNotice()
    {
        return view('auth.verify-email');
    }

    public function verifyEmail(EmailVerificationRequest $request)
    {
        $request->fulfill();
        return redirect()->route('dashboard')->with('ga_event', ['name' => 'email_verified']);
    }

    public function resendVerification(Request $request)
    {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('message', 'Tautan verifikasi baru telah dikirim ke log!');
    }
}