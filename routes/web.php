<?php

use App\Http\Controllers\PostController;

Route::get('/', function () {
    return redirect('/posts');
});

Route::resource('posts', PostController::class);
