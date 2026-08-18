<?php

use App\Http\Controllers\Dashboard\AdminController;
use App\Http\Controllers\Dashboard\CategoriesController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\ProductsController;
use App\Http\Controllers\Dashboard\StoresController;
use App\Http\Controllers\Dashboard\UsersController;
use App\Http\Controllers\Dashboard\TwoFactorAuthenticationController;
use App\Http\Controllers\Dashboard\TranslationController;
use Illuminate\Support\Facades\Route;


    Route::group([
        'prefix' => '/admin/dashboard',
        'as' => 'dashboard.',
        'middleware' => ['auth:admin'],
    ], function(){

    Route::resource('admins', AdminController::class);

    Route::get('/index', [DashboardController::class, 'index'])->name('index');
    Route::get('/categories/index', [CategoriesController::class,'index'])->name('categories.index');
    Route::get('/categories/create', [CategoriesController::class, 'create'])->name('categories.create');
    Route::post('/categories/store', [CategoriesController::class,'store'])->name('categories.store');
    Route::get('/categories/edit/{id}', [CategoriesController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/update/{id}', [CategoriesController::class,'update'])->name('categories.update');
    Route::delete('/categories/delete/{id}', [CategoriesController::class,'destroy'])->name('categories.destroy');

    // Route::resource('categories',CategoriesController::class)->except(['show']);

    Route::resource('stores', StoresController::class);
    Route::resource('products', ProductsController::class);
    Route::resource('users', UsersController::class);

    Route::match(['put', 'post'], '/translate/{group}/{field}', [TranslationController::class, 'translate'])
    ->name('translations.translate')
    ->where([ 'group' =>'[a-z_]+', 'field' =>'[a-z_]+']);


    
    Route::match(['post','put'],'/translate/{group}/{field}/update',[TranslationController::class,'update'])
    ->name('translations.update')
    ->where(['group' => '[a-z_]+', 'field' => '[a-z_]+']);


    Route::match(['post','put','delete'],'/translate/{group}/{field}/delete',[TranslationController::class,'destroy'])
    ->name('translations.destroy')
    ->where(['group' => '[a-z_]+', 'field' => '[a-z_]+']);


    Route::get('/2fa', [TwoFactorAuthenticationController::class, 'index'])->name('2fa');
    });


