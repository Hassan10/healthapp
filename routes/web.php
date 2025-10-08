<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Medical\PatientIntakeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public landing page
Route::get('/', function () {
    return view('welcome');
});

// Authenticated area (handled by Breeze’s auth middleware)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();

        switch ($user->role) {
            case 'admin':
                return view('dash.admin');
            case 'finance':
                return view('dash.finance');
            case 'medical':
                return view('dash.medical');
            case 'operations':
                return view('dash.operations');
            case 'partner':
                return view('dash.partner');
            case 'patient':
            default:
                return view('dash.patient');
        }
    })->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::prefix('medical')->group(function () {
        Route::resource('intake', PatientIntakeController::class)
            ->names('medical.intake');
    });
});

require __DIR__.'/auth.php';
