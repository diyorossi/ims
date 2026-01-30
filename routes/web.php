<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Public CDN route (no authentication required)
Route::get('/cdn/{filename}', [App\Http\Controllers\ImageController::class, 'serve'])->name('cdn.serve');

// Protected routes (require authentication)
Route::middleware(['auth'])->group(function () {
    // Image routes
    Route::resource('images', App\Http\Controllers\ImageController::class)->only([
        'index', 'create', 'store', 'destroy'
    ]);
    
    // User management routes (master only)
    Route::resource('users', App\Http\Controllers\UserController::class)->except(['show']);
    
    // Role management routes (master only)
    Route::resource('roles', App\Http\Controllers\RoleController::class)->except(['show']);
});
