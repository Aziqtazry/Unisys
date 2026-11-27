<?php

use App\Http\Controllers\PortalTokenController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ToyyibPayController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::redirect('/', '/portal');

// Portal picker (SSO landing)
Route::get('/portal', fn () => Inertia::render('PortalPicker'))
    ->middleware('auth')
    ->name('portal.picker');

// Cross-portal SSO tokens (single-use, 60s TTL)
Route::post('/portal/token', [PortalTokenController::class, 'issue'])
    ->middleware('auth')
    ->name('portal.token.issue');
if (! config('app.vercel_demo')) {
    Route::get('/auth/{token}', [PortalTokenController::class, 'consume'])
        ->name('portal.token.consume');
    Route::get('/payment/return', [ToyyibPayController::class, 'return'])->name('payment.return');
    Route::post('/payment/callback', [ToyyibPayController::class, 'callback'])->name('payment.callback');
}

// Portal route groups
require __DIR__.'/portals/hrms.php';
require __DIR__.'/portals/eacademic/admin.php';
require __DIR__.'/portals/eacademic/hepa.php';
require __DIR__.'/portals/eacademic/student.php';

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    if (! config('app.vercel_demo')) {
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    }
});

require __DIR__.'/auth.php';
