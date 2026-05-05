<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\DeliveryFileController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

// 1. Ruta de Bienvenida - LE DAMOS EL NOMBRE 'login'
// Esto evita el error "Route [login] not defined"
Route::get('/', function () {
    return view('welcome');
})->name('login'); 

// 2. Rutas para Login con Google (Solo para invitados)
Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [LoginController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [LoginController::class, 'handleGoogleCallback']);
});

// 3. Rutas Protegidas (Con seguridad de historial)
Route::middleware(['auth', 'prevent-back'])->group(function () {
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/deliveries/create', [DeliveryController::class, 'create'])->name('deliveries.create');
    Route::post('/deliveries', [DeliveryController::class, 'store'])->name('deliveries.store');
    
    Route::get('/files/download/{id}', [DeliveryFileController::class, 'download'])->name('files.download');
    Route::delete('/files/{id}', [DeliveryFileController::class, 'destroy'])->name('files.destroy');
});

// 4. Ruta Pública
Route::get('/v/{uuid}', [DeliveryController::class, 'show'])->name('deliveries.public_show');

// 5. Logout Seguro
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');