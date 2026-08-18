<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function index(){
        // مالنا مفعلين اللغة بملف البرودكت
        // $locale = app()->getlocale();
        // $products = Product::query()
        // ->VisibleForLocale($locale)
        // ->latest()
        // ->get()
        // ->filter(fn(Product $product) => $product->isVisibleForLocale($locale))
        // ->values();
        return view('front.pages.index');
    }
}
