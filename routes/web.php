<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/', function () {
    return redirect()->route('home');
});

Route::get('/admin', function () {
    return redirect()->route('about.index');
})->middleware('auth')->name('admin.index');

Route::prefix('experience')->as('experience.')->controller(ExperienceController::class)->middleware('auth')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{experience}', 'show')->name('show');
    Route::get('/{experience}/edit', 'edit')->name('edit');
    Route::put('/{experience}', 'update')->name('update');
    Route::delete('/{experience}', 'destroy')->name('destroy');
});

Route::prefix('education')->as('education.')->controller(EducationController::class)->middleware('auth')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{education}', 'show')->name('show');
    Route::get('/{education}/edit', 'edit')->name('edit');
    Route::put('/{education}', 'update')->name('update');
    Route::delete('/{education}', 'destroy')->name('destroy');
});


Route::prefix('portfolio')->as('portfolio.')->controller(PortfolioController::class)->middleware('auth')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{portfolio}', 'show')->name('show');
    Route::get('/{portfolio}/edit', 'edit')->name('edit');
    Route::put('/{portfolio}', 'update')->name('update');
    Route::delete('/{portfolio}', 'destroy')->name('destroy');
});

Route::prefix('services')->as('services.')->controller(ServiceController::class)->middleware('auth')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{service}', 'show')->name('show');
    Route::get('/{service}/edit', 'edit')->name('edit');
    Route::put('/{service}', 'update')->name('update');
    Route::delete('/{service}', 'destroy')->name('destroy');
});

Route::prefix('about')->as('about.')->controller(AboutController::class)->middleware('auth')->group(function () {
    Route::get('/', 'index')->name('index');
    // Route::get('/create', 'create')->name('create');
    // Route::post('/', 'store')->name('store');
    // Route::get('/{about}', 'show')->name('show');
    // Route::get('/{about}/edit', 'edit')->name('edit');
    Route::put('/{about}', 'update')->name('update');
    // Route::delete('/{about}', 'destroy')->name('destroy');
});




Auth::routes();


