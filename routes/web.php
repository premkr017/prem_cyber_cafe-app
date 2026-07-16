<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\ContactController;
// use App\Http\Controllers\JobController;

Route::get('/', [HomeController::class, 'index']); // Home
Route::post('/form-submit', [HomeController::class, 'formSubmit']);

Route::get('/about', [AboutController::class, 'index']); // About
Route::get('/services', [ServiceController::class, 'index']); // Services
Route::get('/blog', [BlogController::class, 'index']);
Route::get('/gallery', [GalleryController::class, 'index']);
Route::get('/career', [CareerController::class, 'index']); // Career - sirf 1 baar
Route::get('/jobs', [JobController::class, 'index']);
Route::get('/result', [ResultController::class, 'index']);
Route::get('/contact', [ContactController::class, 'index']);
// Route::get('/jobs', [JobController::class, 'index']);
