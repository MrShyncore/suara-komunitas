<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Gate;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('categories', CategoryController::class)
    ->except('show')
    ->middleware(['auth', 'can:manage-taxonomy']);

Route::resource('tags', TagController::class)
    ->except('show')
    ->middleware(['auth', 'can:manage-taxonomy']);

Route::resource('articles', ArticleController::class)
    ->except('show')
    ->middleware('auth');