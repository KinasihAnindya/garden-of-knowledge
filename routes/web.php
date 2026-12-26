<?php

use App\Http\Controllers\Admin\AboutController as AdminAboutController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\ContributorController as AdminContributorController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProgramController;
use App\Http\Middleware\SetPublicCacheHeaders;
use Illuminate\Support\Facades\Route;

Route::middleware(SetPublicCacheHeaders::class)->group(function (): void {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');
    Route::get('/program', [ProgramController::class, 'index'])->name('programs.index');
    Route::get('/program/{program}', [ProgramController::class, 'show'])->name('programs.show');
    Route::get('/perpustakaan', [BookController::class, 'index'])->name('books.index');
    Route::get('/info-kunjungan', [HomeController::class, 'visitInfo'])->name('visit.info');
    Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
    Route::get('/artikel/{article}', [ArticleController::class, 'show'])->name('articles.show');
    Route::get('/kontributor', [HomeController::class, 'contributors'])->name('contributors');
    Route::get('/donasi', [HomeController::class, 'contributors'])->name('donations');
});

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'create'])->name('login');
        Route::post('/login', [AuthController::class, 'store'])->name('login.store');
    });

    Route::middleware('auth')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('artikel', AdminArticleController::class)
            ->parameters(['artikel' => 'article'])
            ->names('articles')
            ->except(['show']);

        Route::resource('buku', AdminBookController::class)
            ->parameters(['buku' => 'book'])
            ->names('books')
            ->except(['show']);

        Route::put('/program/konten', [AdminProgramController::class, 'updatePageContent'])->name('programs.content.update');
        Route::resource('program', AdminProgramController::class)
            ->parameters(['program' => 'program'])
            ->names('programs')
            ->except(['show']);

        Route::resource('galeri', AdminGalleryController::class)
            ->parameters(['galeri' => 'galleryItem'])
            ->names('gallery')
            ->except(['show']);

        Route::resource('pengelola', AdminContributorController::class)
            ->parameters(['pengelola' => 'contributor'])
            ->names('contributors')
            ->except(['show']);

        Route::get('/tentang-kami', [AdminAboutController::class, 'edit'])->name('about.edit');
        Route::put('/tentang-kami', [AdminAboutController::class, 'update'])->name('about.update');
    });
});
