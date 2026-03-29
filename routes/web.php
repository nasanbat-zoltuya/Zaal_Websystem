<?php

use Illuminate\Support\Facades\Route;

// HOME
Route::get('/', function () {
    return view('home');
});

// SCHEDULE
Route::get('/schedule', function () {
    return view('schedule');
});

// BOOK
Route::get('/book', function () {
    return view('booking');
});

// LOGIN
Route::get('/login', function () {
    return view('auth.login');
});

// REGISTER
Route::get('/register', function () {
    return view('auth.register');
});

// ADMIN
Route::get('/admin', function () {
    return view('admin.dashboard');
});
Route::get('/admin/users', function () {
    return "Users page";
});

Route::get('/admin/halls/create', function () {
    return "Add Hall page";
});

Route::get('/admin/report', function () {
    return "Report page";
});
Route::get('/admin/halls/create', function () {
    return view('admin.create_hall');
});