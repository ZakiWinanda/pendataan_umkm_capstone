<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    /**
     * Tampilkan form login
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi user
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username atau ID Petugas wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $fieldType = filter_var($credentials['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $attemptData = [
            $fieldType => $credentials['username'],
            'password' => $credentials['password'],
        ];

        $remember = $request->boolean('remember');

        if (Auth::attempt($attemptData, $remember)) {
            $request->session()->regenerate();

            Log::info('User authenticated successfully.', [
                'user_id' => Auth::id(),
                'username' => Auth::user()->username,
                'role' => Auth::user()->role,
                'ip' => $request->ip(),
            ]);

            return $this->redirectBasedOnRole(Auth::user());
        }

        Log::warning('Failed authentication attempt.', [
            'identifier' => $credentials['username'],
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->withErrors([
            'username' => 'Kredensial yang Anda masukkan salah atau belum terdaftar.',
        ])->onlyInput('username');
    }

    /**
     * Pengalihan rute berdasarkan hak akses (Role)
     */
    protected function redirectBasedOnRole($user)
    {
        $target = $user->isAdmin() ? route('admin.dashboard') : route('surveyor.dashboard');

        return redirect()->intended($target);
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }
}
