<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!Auth::check()) {
            abort(403, 'Akses ditolak.');
        }

        /** @var User $user */
        $user = Auth::user();

        if ($user->role !== $role) {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
