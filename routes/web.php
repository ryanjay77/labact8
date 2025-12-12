<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return redirect()->route('posts.index');
});

require __DIR__.'/auth.php'; // default auth routes

Route::middleware('auth')->group(function () {
    Route::resource('posts', PostController::class);
});
