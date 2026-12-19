<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    private array $adminEmails = [
        'admin@manhwariders.admin',
    ];

    public function showLogin()
    {
        if (Auth::check() && in_array(strtolower((string) Auth::user()->email), $this->adminEmails, true)) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $userEmail = strtolower((string) Auth::user()->email);
            if (!in_array($userEmail, $this->adminEmails, true)) {
                Auth::logout();
                return back()->withErrors(['email' => 'Akun ini tidak memiliki akses admin.']);
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $refererPath = (string) parse_url((string) $request->headers->get('referer'), PHP_URL_PATH);
        $fromAdminPanel = $request->input('redirect_to') !== 'reader'
            && str_starts_with($refererPath, '/admin');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($fromAdminPanel) {
            return redirect()->route('admin.login');
        }

        return redirect()->route('manhwa.index');
    }
}