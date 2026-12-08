<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckBlacklist
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->is_blacklisted) {
            $reason = Auth::user()->blacklist_reason;
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = 'Akun Anda telah di-blacklist dan tidak dapat mengakses sistem.';
            if ($reason) {
                $message .= ' Alasan: ' . $reason;
            }

            return redirect()->route('login')->with('error', $message);
        }

        return $next($request);
    }
}
