<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika belum login, redirect ke halaman login admin
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        // Ambil data user yang sedang login
        $user = Auth::user();

        // Jika user bukan admin
        if ($user->role !== 'admin') {
            return redirect('/'); // arahkan ke home atau halaman lain
        }

        return $next($request);
    }
}
