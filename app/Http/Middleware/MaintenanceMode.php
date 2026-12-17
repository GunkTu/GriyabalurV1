<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Public pages only. /admin and /edit are never covered, so an admin can
 * always sign in and switch the site back on. Signed-in editors still see the site.
 */
class MaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Setting::read('maintenance.enabled', false)) {
            return $next($request);
        }

        $user = $request->user();
        if ($user && $user->canEditContent()) {
            return $next($request);
        }

        $message = Setting::read('maintenance.message', [
            'en' => 'We are updating the site. Please check back soon.',
            'id' => 'Kami sedang memperbarui situs. Silakan kembali sebentar lagi.',
        ]);

        return response()
            ->view('maintenance', ['message' => $message], 503)
            ->header('Retry-After', '3600');
    }
}
