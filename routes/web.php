<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VakanceController;
use App\Http\Controllers\ApplicationController;
use App\Http\Middleware\StudentMiddleware;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Mājas lapa - pieejama visiem
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Autentifikācija - pieejama neautentificētiem
Route::middleware('guest')->group(function () {

    // Login
    Route::get('login', [AuthController::class, 'index'])->name('login');
    Route::post('login', [AuthController::class, 'doLogin'])->name('do.login');

    // Reģistrācija
    Route::get('registration', [AuthController::class, 'registration'])->name('register');
    Route::post('registration', [AuthController::class, 'doRegistration'])->name('do.register');
});

// Logout - aizsargāts
Route::post('logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Publiski pieejamas vakances
Route::get('/darbs', [VakanceController::class, 'index'])->name('vakances.index');
Route::get('/vakances/{vakance}', [VakanceController::class, 'show'])
    ->where('vakance', '[0-9]+')
    ->name('vakances.show');


// Visas aizsargātās lapas - jābūt ielogotam
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    // Profila lapa
    Route::get('/profile', function () {
        return view('profile', ['user' => auth()->user()]);
    })->name('profile');

    // Studenta maršruti (SALABOTS)
    Route::middleware([StudentMiddleware::class])->group(function () {

        // Pieteikties vakancēm
        Route::get('/apply/{id}', [ApplicationController::class, 'create'])->name('applications.create');
        Route::post('/apply/{id}', [ApplicationController::class, 'store'])->name('applications.store');

        // Studenta pieteikumi
        Route::get('/pieteikumi', [ApplicationController::class, 'myApplications'])->name('applications.my');
    });

    // Admina maršruti
    Route::middleware([\App\Http\Middleware\AdminMiddleware::class])->group(function () {

        // Vakances CRUD (izņem index/show)
        Route::resource('vakances', VakanceController::class)->except(['index', 'show']);

        // Admina paša vakances
        Route::get('/vakances/mine', [VakanceController::class, 'mine'])->name('vakances.mine');

        // Visu pieteikumu pārvaldība
        Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
        Route::post('/applications/{application}/decision', [ApplicationController::class, 'decision'])->name('applications.decision');
    });

    // Application show - gan admin, gan pieteikuma īpašnieks
    Route::get('/applications/{application}', [ApplicationController::class, 'show'])->name('applications.show');
});