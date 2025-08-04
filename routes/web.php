<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

//Routes News

Route::view('contacto', 'contacto')->name('contacto')->middleware('auth');
Route::view('about', 'about')->name('about');
Route::get('blog', [PostController::class, 'index'])->name('posts.index');

// Route::get('blog/create',[PostController::class, 'create'])->name('posts.create');
// Route::post('/blog', [PostController::class, 'store'])->name('posts.store');
// Route::get('blog/{post}',[PostController::class, 'show'])->name('posts.show');
// Route::get('blog/{post}/edit',[PostController::class, 'edit'])->name('posts.edit');
// Route::patch('blog/{post}', [PostController::class, 'update'])->name('posts.update');
// Route::delete('blog/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

Route::resource('blog', PostController::class)
    ->parameters(['blog' => 'post'])
    ->names('posts');






Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
