<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $currentRole = $user->role ?? 'admin';

        if ($currentRole !== $role) {
            if ($currentRole === 'user') {
                return redirect()->route('user.home');
            }

            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}