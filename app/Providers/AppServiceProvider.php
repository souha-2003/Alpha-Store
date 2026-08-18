<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;
// use Illuminate\View;
use App\Models\Category;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.website.front', function($view){
            $locale = app()->getlocale();
            $headerCategories = Category::query()
            ->VisibleForLocale($locale)
            ->orderBy('name')
            ->get()
            ->filter(fn(Category $category) => $category->isVisibleForLocale($locale))
            ->values();
            $view->with('headerCategories', $headerCategories);
        });
            
        Paginator::useBootstrapFour();

        Validator:: extend(
            'filter',
            function ($attribute, $value){
                if ($value === 'test'){
                return false;
                }
                if ($value === 'food'){
                    return false;
                }
                return true;
            },
            'The :attribute is not allowed'
            );
    }
}
