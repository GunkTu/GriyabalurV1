<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Guards the in-page editor and its API. "admin" additionally requires the Admin role.
 * Checked on the server for every request, so hiding a button is never the only protection.
 */
class EnsureCmsEditor
{
    public function handle(Request $request, Closure $next, ?string $level = null): Response
    {
        $user = $request->user();

        if (! $user) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Sesi berakhir. Masuk lagi untuk melanjutkan.'], 401)
                : redirect()->guest(route('login'));
        }

        $allowed = $level === 'admin' ? $user->isAdmin() : $user->canEditContent();
        if (! $allowed) {
            abort(403, $level === 'admin' ? 'Hanya admin yang dapat melakukan ini.' : 'Akun ini tidak aktif atau tidak berhak mengedit.');
        }

        return $next($request);
    }
}
