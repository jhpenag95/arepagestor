<?php

use Illuminate\Support\Facades\Route;

// Todo el sistema vive en /admin (Filament)
Route::get('/', function () {
    return redirect('/admin');
});
