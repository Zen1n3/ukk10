<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showSiswaLoginForm(): View
    {
        return view('auth.login');
    }

    public function showAdminLoginForm(): View
    {
        return view('auth.admin-login');
    }

    public function loginSiswa(Request $request): RedirectResponse
    {
        $request->validate([
            'nisn' => 'required|digits_between:5,20',
            'password' => 'required|string',
        ]);

        $user = User::where('role', 'siswa')
            ->whereHas('siswa', function ($query) use ($request) {
                $query->where('nisn', $request->nisn);
            })
            ->first();

        return $this->attemptLogin($request, $user, 'siswa');
    }

    public function loginAdmin(Request $request): RedirectResponse
    {
        $request->validate([
            'npsn' => 'required|digits_between:5,20',
            'password' => 'required|string',
        ]);

        $user = User::where('role', 'admin')
            ->whereHas('admin', function ($query) use ($request) {
                $query->where('npsn', $request->npsn);
            })
            ->first();

        return $this->attemptLogin($request, $user, 'admin');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    private function attemptLogin(Request $request, ?User $user, string $role): RedirectResponse
    {
        if (!$user) {
            return back()
                ->withErrors(['account' => 'Akun tidak ditemukan.'])
                ->withInput();
        }

        if (!Auth::attempt(['email' => $user->email, 'password' => $request->password])) {
            return back()
                ->withErrors(['password' => 'Password salah.'])
                ->withInput();
        }

        $request->session()->regenerate();

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Login admin berhasil.');
        }

        return redirect()->route('siswa.dashboard')->with('success', 'Login siswa berhasil.');
    }
}
