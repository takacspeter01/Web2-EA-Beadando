<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Inertia\Inertia;

Route::get('/', function () {
    // Beolvassa a public/dimension/index.html tartalmát és visszaadja
    $path = public_path('dimensions/index.html');
    if (File::exists($path)) {
        return File::get($path);
    }
    abort(404);
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
