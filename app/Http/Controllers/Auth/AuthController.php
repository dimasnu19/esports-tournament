<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman Login publik.
     */
    public function showLogin()
    {
        return view('landing.auth.login');
    }

    /**
     * Memproses login pengguna (menolak akun berstatus blacklist).
     */
    public function login(Request $request)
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
            $reason = $user->blacklist_reason ?? 'Akun Anda diblokir oleh panitia.';
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Login ditolak: ' . $reason);
        }

        $request->session()->regenerate();

        if (($user->role ?? 'user') === 'admin' && Route::has('admin.dashboard')) {
            return redirect()->intended(route('admin.dashboard'));
        }

        if (($user->role ?? 'user') === 'user' && Route::has('user.dashboard')) {
            return redirect()->intended(route('user.dashboard'));
        }

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Menampilkan halaman Register akun peserta baru.
     */
    public function showRegister()
    {
        return view('landing.auth.register');
    }

    /**
     * Memproses registrasi akun peserta baru.
     */
    public function register(Request $request)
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

        $targetRoute = Route::has('user.dashboard') ? route('user.dashboard') : route('dashboard');

        return redirect($targetRoute)->with('success', 'Registrasi berhasil! Selamat datang di Arena E-Sports.');
    }

    /**
     * Logout pengguna dari sesi aktif.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari akun.');
    }
}
