<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\RecipeController;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminProfileController;

use App\Http\Controllers\Auth\RegisteredUserController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| EMAIL VERIFICATION ROUTES (OPTIONAL)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::post('/email/verification-notification', function () {
        request()->user()->sendEmailVerificationNotification();
        return back()->with('status', 'Verification link sent!');
    })->name('verification.send');

    Route::get('/email/verify/{id}/{hash}', function (
        \Illuminate\Foundation\Auth\EmailVerificationRequest $request
    ) {
        $request->fulfill();
        return redirect()->route('dashboard');
    })->middleware('signed')->name('verification.verify');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED USERS (MAIN APP)
|--------------------------------------------------------------------------
| NOTE:
| - NO 'verified' middleware (prevents login loop)
| - is_blocked added (blocks blocked users)
*/
Route::middleware(['auth', 'is_blocked'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/calendar', function () {
        return view('calendar');
    })->name('calendar');

    Route::get('/recipes', [RecipeController::class, 'index'])
        ->name('recipes');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::post('/items', [ItemController::class, 'store'])
        ->name('items.store');

    Route::delete('/items/{item}', [ItemController::class, 'destroy'])
        ->name('items.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {

    Route::get('/', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    Route::post('/users/{user}/toggle', [AdminUserController::class, 'toggleBlock'])
        ->name('admin.users.toggle');

    Route::get('/profile', [AdminProfileController::class, 'edit'])
        ->name('admin.profile.edit');

    Route::post('/profile', [AdminProfileController::class, 'update'])
        ->name('admin.profile.update');
});

/*
|--------------------------------------------------------------------------
| TEST MAIL (DEV ONLY)
|--------------------------------------------------------------------------
*/
Route::get('/test-mail', function () {
    Mail::raw('FreshTrack test email', function ($message) {
        $message->to('harshilchavan22@gmail.com')
                ->subject('Mail Test');
    });

    return 'Mail sent';
});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';


Route::post('/send-otp', [RegisteredUserController::class, 'sendOtp'])
    ->name('send.otp');