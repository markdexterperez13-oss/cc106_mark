<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return view('welcome');
});
 
Route::resource('users', UserController::class);
Route::resource('posts', PostController::class); 
Route::get('/dashboard', function () {
    $totalUsers = \App\Models\User::count();
    $totalPosts = \App\Models\Post::count();
    return view('dashboard.index', compact('totalUsers', 'totalPosts'));
});

Route::get('/settings', function () {
    return view('settings.index');
});

Auth::routes();