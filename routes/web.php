<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Usercontroller;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {


    Route::get('/register', function () {
        return view('register');
    })->name('register');
});
Route::get('/login', function () {
    return view('login');
})->name('login');
Route::post('/login', [Usercontroller::class, 'login'])->name('login');
Route::resource('users', Usercontroller::class)->names([
    'index' => 'users.index',
    'create' => 'users.create',
    'store' => 'users.store',
    'show' => 'users.show',
    'edit' => 'users.edit',
    'update' => 'users.update',
    'destroy' => 'users.destroy',
]);


Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect()->route('login')->with('success', 'Your email has been verified. You can now log in.');
})->middleware(['auth', 'signed'])->name('verification.verify');
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();

    return back()->with('resent', true);
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('dashboard');
    Route::get('/profile', function () {
        return view('user.profile');
    })->name('profile');
    Route::get('/settings', function () {
        return view('user.settings');
    })->name('settings');
    Route::get('/expenses', function () {
        return view('user.expenses');
    })->name('expenses');
    Route::get('/budgets', function () {
        return view('user.budgets');
    })->name('budgets');
    Route::get('/goals', function () {
        return view('user.goals');
    })->name('goals');
});
Route::get('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');
