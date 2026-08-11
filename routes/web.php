<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::middleware('auth')->group(function () {
    Route::get('/admin', function () {
        $user = Auth::user();
        if (strtolower($user->role->name ?? '') !== 'admin') return redirect('/');
        return view('admin.dashboard');
    });

    Route::get('/kader', function () {
        $user = Auth::user();
        if (strtolower($user->role->name ?? '') !== 'kader') return redirect('/');
        return view('kader.dashboard');
    });

    Route::get('/ibu', function () {
        $user = Auth::user();
        if (strtolower($user->role->name ?? '') !== 'ibu') return redirect('/');
        return view('ibu.dashboard');
    });
});

require __DIR__.'/auth.php';
