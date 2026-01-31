<?php

use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NewsController::class, 'index']);
Route::get('/category/{category:slug}', [NewsController::class, 'category'])->name('category.show');
Route::get('/article/{article:slug}', [NewsController::class, 'article'])->name('article.show');
