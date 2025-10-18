<?php

use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\CountryController;
use App\Http\Controllers\Backend\EpisodeController;
use App\Http\Controllers\Backend\GenreController;
use App\Http\Controllers\Backend\MovieController;
use App\Http\Controllers\Frontend\IndexController;
use App\Http\Controllers\ProfileController;
use App\Models\Genre;
use Illuminate\Support\Facades\Route;


//FRONTEND
Route::get('/', [IndexController::class, 'home'])->name('home');
Route::get('/danh-muc/{slug}', [IndexController::class, 'category'])->name('category');
Route::get('/the-loai/{slug}', [IndexController::class, 'genre'])->name('genre');
Route::get('/quoc-gia/{slug}', [IndexController::class, 'country'])->name('country');
Route::get('/phim/{slug}', [IndexController::class, 'movie'])->name('movie');
Route::get('/tap', [IndexController::class, 'episode'])->name('tap');
Route::get('/xem-phim/{slug}', [IndexController::class, 'watch'])->name('watch');
Route::get('/tim-kiem', [IndexController::class, 'search'])->name('tim-kiem');




//BACKEND
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// <!--Danh mục phim -->
Route::resource('category', CategoryController::class);

// <!--Thể loại  phim -->
Route::resource('genre', GenreController::class);

// <!--Quốc gia -->
Route::resource('country', CountryController::class);

// <!--Tập phim -->
Route::resource('episode', EpisodeController::class);
Route::get('/select-movie', [EpisodeController::class, 'select_movie'])->name('select-movie');
Route::get('/update-topview', [MovieController::class, 'update_topview']);
Route::get('/filter-topview', [MovieController::class, 'filter_topview']);
Route::get('/filter-topview-default', [MovieController::class, 'filter_topview_default']);





// <!--phim -->
Route::resource('movie', MovieController::class);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
