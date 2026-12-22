<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check() ? redirect('/dapur') : redirect('/login');
});

Route::get('/login', function () {
    if (Auth::check()) {
        return redirect('/dapur');
    }
    return view('auth.login');
})->name('login');

Route::middleware('auth')->group(function (): void {
    Route::get('/dapur', fn () => view('pages.dapur', ['activePage' => 'dapur']));
    Route::get('/pesanan', fn () => view('pages.pesanan', ['activePage' => 'pesanan']));
    Route::get('/menu', fn () => view('pages.menu', ['activePage' => 'menu']));
    Route::get('/riwayat', fn () => view('pages.riwayat', ['activePage' => 'riwayat']));
});
