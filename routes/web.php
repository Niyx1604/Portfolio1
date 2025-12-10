<?php

use App\Http\Controllers\AssetsController;
use App\Http\Controllers\CertificatesController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/certificates', [CertificatesController::class, 'index'])
    ->middleware(env('CERTS_REQUIRE_AUTH', false) ? ['auth'] : [])
    ->name('certificates');

Route::get('/certificates/thumb/{file}', [CertificatesController::class, 'thumbnail'])
    ->where('file', '.*');

Route::get('/certificates/{file}', [CertificatesController::class, 'show'])
    ->where('file', '.*');

Route::post('/certificates/upload', [CertificatesController::class, 'store'])
    ->middleware(env('CERTS_REQUIRE_AUTH', false) ? ['auth'] : []);

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/assets/{path}', [AssetsController::class, 'file'])->where('path', '.*');
Route::get('/profile.jpg', [AssetsController::class, 'profile']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile/view', [ProfileController::class, 'show'])->name('profile.view');
    Route::post('/profile/photo', [ProfileController::class, 'uploadPhoto'])->name('profile.photo.upload');
    Route::get('/profile/photo', [ProfileController::class, 'photo'])->name('profile.photo');
});

Route::get('/api/certificates', function () {
    $ctrl = app(\App\Http\Controllers\CertificatesController::class);

    return response()->json(['items' => $ctrl->listItems()]);
});

require __DIR__.'/auth.php';
