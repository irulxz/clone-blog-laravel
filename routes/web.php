<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('dashboard', \App\Livewire\Dashboard::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

/*
|--------------------------------------------------------------------------
| Blog Routes 📝
|--------------------------------------------------------------------------
*/

// list post
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

// form tambah
Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');

// simpan
Route::post('/posts/store', [PostController::class, 'store'])->name('posts.store');

// 🔥 EDIT (HARUS DI ATAS SHOW)
Route::get('/posts/{id}/edit', [PostController::class, 'edit'])->name('posts.edit');

// 🔥 UPDATE
Route::put('/posts/{id}', [PostController::class, 'update'])->name('posts.update');

// 🔥 DELETE
Route::delete('/posts/{id}', [PostController::class, 'destroy'])->name('posts.destroy');

// 🔥 DETAIL (TARUH PALING BAWAH BIAR TIDAK TABRAKAN)
Route::get('/posts/{slug}', [PostController::class, 'show'])->name('posts.show');

require __DIR__ . '/auth.php';