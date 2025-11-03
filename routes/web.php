<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AdController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SocialmediaController;
use App\Http\Controllers\BreakingNewsController;
use App\Http\Controllers\FrontController;

    Route::get('/', [FrontController::class, 'home'])->name('home');



Route::get('section/{id}', [FrontController::class, 'section'])->name('section');
Route::get('ads/video/download/{ad}', [FrontController::class, 'downloadVideo'])->name('ads.video.download');
Route::get('ads/details/{ad}', [FrontController::class, 'adsDetails'])->name('ads.details');
Route::get('articles/details/{article}', [FrontController::class, 'articleDetails'])->name('articles.details');
 Route::get('/ads', function () {
    return \App\Models\Ad::all();
});
Route::middleware('auth')->group(function () {
    Route::resource('sections', SectionController::class);
    Route::resource('my-ads', AdController::class);

    Route::resource('articles', ArticleController::class);

    Route::resource('breaking-news', BreakingNewsController::class);
    Route::post('breaking-news/{breakingNews}/toggle', [BreakingNewsController::class, 'toggleStatus'])
         ->name('breaking-news.toggle');
    Route::get('/dashboard', [DashboardController::class, 'report'])->name('dashboard');
    Route::get('/socialmedia/edit', [SocialmediaController::class, 'edit'])->name('socialmedia.edit');
    Route::post('/socialmedia/create', [SocialmediaController::class, 'store'])->name('socialmedia.store');
    Route::put('/socialmedia/update', [SocialmediaController::class, 'update'])->name('socialmedia.update');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
