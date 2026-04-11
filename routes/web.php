<?php

use Illuminate\Support\Facades\Route;

// Controllers Front
use App\Http\Controllers\Front\FrontController;
use App\Http\Controllers\Front\HeroController as FrontHeroController;

// Controllers Auth
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ProfileController;

// Controllers Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HeroController as AdminHeroController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;

/*
|--------------------------------------------------------------------------
| Front Routes
|--------------------------------------------------------------------------
*/
Route::name('front.')->group(function () {
    Route::get('/',                  [FrontController::class, 'index'])->name('home');
    Route::get('/about',             [FrontController::class, 'about'])->name('about');
    Route::get('/resume',            [FrontController::class, 'resume'])->name('resume');
    Route::get('/services',          [FrontController::class, 'services'])->name('services');
    Route::get('/portfolio',         [FrontController::class, 'portfolio'])->name('portfolio');
    Route::get('/portfolio-details', [FrontController::class, 'portfolioDetails'])->name('portfolio-details');
    Route::get('/contact',           [FrontController::class, 'contact'])->name('contact');
    Route::get('/heroes',            [FrontHeroController::class, 'index'])->name('heroes');
});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/register',  [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::get('/login',     [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login',    [AuthenticatedSessionController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

/*
|--------------------------------------------------------------------------
| Profile Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('heroes',     AdminHeroController::class);
    Route::resource('categories', AdminCategoryController::class);
    Route::resource('products',   AdminProductController::class);
});