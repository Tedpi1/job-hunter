<?php
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\SavedJobController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;



// Route::get('/', function () {
//     return view('welcome');
// });

Route::middleware('guest')->group(function () {

    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->name('register.store');

    // Login
    Route::get('/', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/', [LoginController::class, 'store'])
        ->name('login.store');

});

Route::middleware('auth','verified')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');
    // Logout
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');

    // Browse Jobs
    Route::get('/job', [JobController::class, 'index'])
        ->middleware('auth')
        ->name('job');
});

//saving and deleting jobs
Route::middleware(['auth'])->group(function () {

    Route::post('/jobs/{vacancy}/save', [SavedJobController::class, 'store'])
        ->name('jobs.save');
    Route::delete('/jobs/{vacancy}/unsave', [SavedJobController::class, 'destroy'])
        ->name('jobs.unsave');
});

// Email verification notice
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

// Verify email
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {

    $request->fulfill();

    return redirect('/dashboard');

})->middleware(['auth', 'signed'])->name('verification.verify');

// Resend verification email
Route::post('/email/verification-notification', function (Request $request) {

    $request->user()->sendEmailVerificationNotification();

    return back()->with('status', 'verification-link-sent');

})->middleware(['auth', 'throttle:6,1'])->name('verification.send');
