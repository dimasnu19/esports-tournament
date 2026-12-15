<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman Login publik.
     */
    public function showLogin(): View
    {
        return view('landing.auth.login');
    }

    /**
     * Alias untuk kompatibilitas route/controller yang memanggil showLoginForm.
     */
    public function showLoginForm(): View
    {
        return $this->showLogin();
    }

    /**
     * Memproses login pengguna (menolak akun berstatus blacklist).
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Email atau password yang Anda masukkan tidak sesuai.');
        }

        $user = Auth::user();

        if (!empty($user->is_blacklisted) && $user->is_blacklisted == true) {
            $reason = $user->blacklist_reason;
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = 'Akun Anda berstatus blacklist dan tidak diizinkan login.';
            if ($reason) {
                $message .= ' Alasan: ' . $reason;
            }

            return redirect()->route('login')->with('error', $message);
        }

        $request->session()->regenerate();

        if (($user->role ?? 'user') === 'admin') {
            return redirect()->intended(
                Route::has('admin.dashboard') ? route('admin.dashboard') : route('dashboard')
            )->with('success', 'Login berhasil! Selamat datang, ' . $user->name . '.');
        }

        return redirect()->intended(
            Route::has('user.dashboard') ? route('user.dashboard') : route('history')
        )->with('success', 'Login berhasil! Selamat datang, ' . $user->name . '.');
    }

    /**
     * Menampilkan halaman Register akun peserta baru.
     */
    public function showRegister(): View
    {
        return view('landing.auth.register');
    }

    /**
     * Memproses registrasi akun peserta baru.
     */
    public function register(Request $request): RedirectResponse
    {
        $hasNickname = Schema::hasColumn('users', 'nickname');
        $hasRole = Schema::hasColumn('users', 'role');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'nickname' => $hasNickname
                ? ['required', 'string', 'max:100', 'unique:users,nickname']
                : ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];

        $validated = $request->validate($rules);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ];

        if ($hasNickname) {
            $data['nickname'] = $validated['nickname'];
        }

        if ($hasRole) {
            $data['role'] = 'user';
        }

        $user = User::create($data);

        Auth::login($user);
        $request->session()->regenerate();

        $targetRoute = Route::has('user.dashboard') ? route('user.dashboard') : route('history');

        return redirect($targetRoute)->with('success', 'Registrasi berhasil! Selamat datang di Arena E-Sports.');
    }

    /**
     * Logout pengguna dari sesi aktif.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari sistem.');
    }
}
