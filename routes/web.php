<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,DashboardController,ArticleController,CategoryController,TagController,ProfileController,PublicArticleController};
Route::get('/', [PublicArticleController::class, 'index'])->name('home');
Route::get('/berita/{slug}', [PublicArticleController::class, 'show'])->name('berita.show');
Route::middleware('guest')->group(function(){ Route::get('/login',[AuthController::class,'login'])->name('login'); Route::post('/login',[AuthController::class,'authenticate'])->name('login.post'); Route::get('/register',[AuthController::class,'register'])->name('register'); Route::post('/register',[AuthController::class,'store'])->name('register.post'); });
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->prefix('admin')->group(function(){ Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard'); Route::resource('categories',CategoryController::class)->except(['show']); Route::resource('tags',TagController::class)->except(['show']); Route::resource('articles',ArticleController::class)->except(['show']); Route::get('/profile',[ProfileController::class,'edit'])->name('profile.edit'); Route::post('/profile',[ProfileController::class,'update'])->name('profile.update'); });
