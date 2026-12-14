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
        if (!Auth::check()) {
            abort(403, 'Silakan login terlebih dahulu.');
        }

        $adminEmails = [
            'admin@manhwariders.admin',
        ];

        $userEmail = strtolower((string) Auth::user()->email);

        if (!in_array($userEmail, $adminEmails, true)) {
            abort(403, 'Akses ditolak. Khusus admin.');
        }

        return $next($request);
    }
}