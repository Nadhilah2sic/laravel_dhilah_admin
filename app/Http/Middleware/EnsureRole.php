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

        if (! $user || $user->role !== $role) {
            // Admin yang membuka halaman pemilik diarahkan ke panel admin, dan sebaliknya.
            if ($user) {
                return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'dashboard');
            }

            return redirect()->route('login');
        }

        return $next($request);
    }
}
