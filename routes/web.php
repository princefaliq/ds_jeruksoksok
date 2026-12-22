<?php

use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('public.home');


Route::get('/{slug}', [PageController::class, 'show'])
    ->name('page.show')
    // Regex ini artinya: "Cocokkan string apapun, KECUALI yang diawali dengan admin, login, atau api"
    ->where('slug', '^(?!admin|login|api).*$');
require __DIR__.'/settings.php';
require __DIR__.'/admin.php';
