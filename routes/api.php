<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TestController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Admin\SyllabusController;
use App\Http\Controllers\Admin\GalleryController;



Route::get('/test', [TestController::class, 'index']);
Route::get('/users', [UserController::class, 'index']);

Route::get('/syllabus', [SyllabusController::class, 'api']);
Route::get('/gallery', [GalleryController::class, 'api']);