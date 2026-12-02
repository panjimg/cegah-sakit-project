<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DiseaseController as AdminDiseaseController;
use App\Http\Controllers\Admin\PreventionStepController as AdminPreventionStepController;
use App\Http\Controllers\Admin\QuizController as AdminQuizController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\DiseaseController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/penyakit', [DiseaseController::class, 'index'])->middleware('throttle:search')->name('diseases.index');
Route::get('/penyakit/{disease:slug}', [DiseaseController::class, 'show'])->name('diseases.show');
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/kuis', [QuizController::class, 'index'])->name('quizzes.index');
Route::get('/kuis/{category:slug}', [QuizController::class, 'show'])->name('quizzes.show');
Route::post('/kuis/{category:slug}', [QuizController::class, 'submit'])->middleware('throttle:quiz')->name('quizzes.submit');
Route::get('/kalkulator-bmi', [PageController::class, 'bmi'])->name('tools.bmi');
Route::get('/jadwal-imunisasi', [PageController::class, 'immunization'])->name('tools.immunization');
Route::get('/tentang', [PageController::class, 'about'])->name('pages.about');
Route::get('/kontak', [PageController::class, 'contact'])->name('pages.contact');
Route::get('/disclaimer', [PageController::class, 'disclaimer'])->name('pages.disclaimer');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::middleware('auth')->group(function () {
    Route::get('/favorit', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorit/{disease:slug}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    Route::get('/dashboard', fn () => auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('favorites.index'))->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::resource('categories', AdminCategoryController::class)->except(['show']);
    Route::resource('diseases', AdminDiseaseController::class)->except(['show']);
    Route::resource('prevention-steps', AdminPreventionStepController::class)
        ->parameters(['prevention-steps' => 'prevention_step'])
        ->except(['show']);
    Route::resource('quizzes', AdminQuizController::class)->except(['show']);
    Route::resource('articles', AdminArticleController::class)->except(['show']);
    Route::resource('users', AdminUserController::class)->only(['index', 'update', 'destroy']);
});

require __DIR__.'/auth.php';
