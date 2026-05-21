<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\HeroController;
use App\Http\Controllers\Admin\SyllabusController;
use App\Http\Controllers\Admin\GalleryController;

Route::get('/', function () {
    return view('welcome');
});


Route::prefix('admin')->group(function () {
    Route::get('/hero', [HeroController::class, 'index'])->name('admin.hero.index');
    Route::post('/hero', [HeroController::class, 'store'])->name('admin.hero.store');

    Route::get('/syllabus', [SyllabusController::class, 'index'])->name('admin.syllabus.index');
    Route::get('/syllabus/create', [SyllabusController::class, 'create'])->name('admin.syllabus.create');
    Route::post('/syllabus', [SyllabusController::class, 'store'])->name('admin.syllabus.store');

    Route::get('gallery', [GalleryController::class,'index'])->name('admin.gallery.index');
    Route::get('gallery/create', [GalleryController::class,'create'])->name('admin.gallery.create');
    Route::post('gallery', [GalleryController::class,'store'])->name('admin.gallery.store');
    Route::delete('gallery/{gallery}', [GalleryController::class,'destroy'])->name('admin.gallery.destroy');

});

Route::get('/api/syllabus', [SyllabusController::class, 'api']);
Route::get('/api/gallery', [GalleryController::class, 'api']);