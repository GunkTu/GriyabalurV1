<?php

use App\Cms\CmsException;
use App\Http\Middleware\EnsureCmsEditor;
use App\Http\Middleware\MaintenanceMode;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Situs diakses lewat Cloudflare Tunnel (HTTPS di luar, HTTP ke Nginx). Tanpa ini Laravel
        // mengira request-nya http:// sehingga alamat Livewire/Filament memakai http:// dan login
        // diblokir browser (mixed content). Server hanya terjangkau lewat tunnel dan jaringan rumah.
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'cms' => EnsureCmsEditor::class,
            'maintenance' => MaintenanceMode::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // A refused edit comes back as a plain message the editor can read.
        $exceptions->render(fn (CmsException $e) => response()->json(['message' => $e->getMessage()], $e->status));

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*', 'cms/*') || $request->expectsJson(),
        );
    })->create();
