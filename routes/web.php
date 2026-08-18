<?php

use App\Http\Controllers\Front\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\LocaleController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard/breeze', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

// Redirect root to Arabic
Route::redirect('/', '/ar');

// Locale switch route
Route::get('/switch_language/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
], function(){
    Route::get('/',[HomeController::class, 'index'])->name('home');
});


// require __DIR__.'/auth.php';
require __DIR__.'/dashboard.php';
require __DIR__.'/user.php';
require __DIR__.'/role-permession.php';
