<?php

use App\Http\Controllers\CmsController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// Laravel's auth redirect needs a route named "login". The panel owns the real form.
Route::get('/login', fn () => redirect()->route('filament.admin.auth.login'))->name('login');

// Public site. Heritage is the main theme; Modern (/modern/) shares the same content later.
Route::middleware('maintenance')->group(function () {
    Route::get('/', [SiteController::class, 'heritage'])->name('home');
});

// In-page editor. Never covered by maintenance mode.
Route::middleware('cms')->group(function () {
    Route::get('/edit', [CmsController::class, 'edit'])->name('cms.edit');
    Route::get('/edit/preview', [CmsController::class, 'preview'])->name('cms.preview');

    Route::prefix('cms')->group(function () {
        Route::post('/op', [CmsController::class, 'op'])->name('cms.op');
        Route::get('/check', [CmsController::class, 'check'])->name('cms.check');
        Route::get('/media', [CmsController::class, 'media'])->name('cms.media');
        Route::post('/media', [CmsController::class, 'upload'])->name('cms.upload');
    });
});

Route::middleware('cms:admin')->prefix('cms')->group(function () {
    Route::post('/publish', [CmsController::class, 'publish'])->name('cms.publish');
    Route::post('/discard', [CmsController::class, 'discard'])->name('cms.discard');
    Route::post('/maintenance', [CmsController::class, 'maintenance'])->name('cms.maintenance');
});
