<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function home(): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        return $this->redirectToHome();
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectToHome();
        }

        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectToHome();
        }

        if (Auth::attempt($request->validated())) {
            $request->session()->regenerate();

            return $this->redirectToHome();
        }

        return back()
            ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
            ->onlyInput('email', 'login_mode');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda berhasil keluar.');
    }

    private function redirectToHome(): RedirectResponse
    {
        $user = Auth::user();

        abort_unless($user instanceof User, 403);

        $route = match ($user->role?->name) {
            'Siswa', 'Guru' => 'dashboard',
            'Petugas Sarpras' => 'petugas.dashboard',
            'Admin' => 'admin.dashboard',
            default => abort(403),
        };

        return redirect()->route($route);
    }
}
