<?php

use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\StoreController;
use App\Http\Controllers\User\ProductController;
use App\Http\Controllers\User\TeamController;
use App\Http\Controllers\User\TwoFactorAuthenticationController;
use App\Http\Controllers\User\ProfileController;
use Illuminate\Support\Facades\Route;


    Route::group([
        'prefix' => '/user',
        'as' => 'user.',
        'middleware' => ['auth:web'],
    ], function(){

        Route::get('/dashboard',[DashboardController::class, 'index'])->name('dashboard');
        Route::get('/2fa',[TwoFactorAuthenticationController::class, 'index'])->name('2fa');

        // profile routes
        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile',[ProfileController::class, 'update'])->name('profile.update');
        
        // store routes
        Route::get('/store/create', [StoreController::class, 'create'])->name('store.create');
        Route::post('/store', [StoreController::class, 'store'])->name('store.store');

        // store routes with middleware user.has.store
        Route::middleware('user.has.store')->group(function(){

            Route::get('/store/edit', [StoreController::class, 'edit'])->name('store.edit');
            Route::put('/store', [StoreController::class, 'update'])->name('store.update');
            // Route::delete('/store', [StoreController::class, 'destroy'])->name('store.destroy');

            // product routes
            Route::resource('products', ProductController::class);

            // team routes
            Route::get('/team', [TeamController::class, 'index'])->name('team.index');
            Route::get('/team/create', [TeamController::class, 'create'])->name('team.create');
            Route::post('/team/store', [TeamController::class, 'store'])->name('team.store');
            Route::get('/team/{member}/edit', [TeamController::class, 'edit'])->name('team.edit');
            // Route::get('/team/edit/{id}', [TeamController::class, 'edit'])->name('team.edit');
            Route::put('/team/{member}/update', [TeamController::class, 'update'])->name('team.update');
            Route::delete('/team/{member}/delete', [TeamController::class, 'destroy'])->name('team.destroy');
        });


    
});