<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('login');
    })->name('login');

    Route::get('/register', function () {
        return view('register');
    })->name('register');

});
Route::middleware('')->group(function(){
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
Route::post('/logout', function (Request $request) {})->middleware('auth')->name('logout');
