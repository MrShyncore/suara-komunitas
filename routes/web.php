<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Gate;
use App\Http\controllers\BlogController;
use App\Http\controllers\CommentController;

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
    
Route::get('/', [BlogController::class, 'index'])->name('blog.index');
Route::get('/artikel/{article:slug}', [BlogController::class, 'show'])->name('blog.show');

Route::post('/artikel/{article:slug}/komentar', [CommentController::class, 'store'])
    ->name('comments.store')->middleware('auth');
Route::delete('/komentar/{comment}', [CommentController::class, 'destroy'])
    ->name('comments.destroy')->middleware('auth');