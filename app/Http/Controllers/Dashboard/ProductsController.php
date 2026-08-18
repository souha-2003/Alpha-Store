<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Store;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    //

    public function index(){
        # بلا فلترة
        return view('dashboard.pages.products.index', [
            'products' => Product::with(['category', 'store'])->latest()->paginate(10)
        ]);
    }


    public function create(){
        return view('dashboard.pages.products.create', [
            'product' => new Product(),
            'categories' => Category::pluck('name', 'id'),
            'stores' => Store::pluck('name', 'id'),
        ]);
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'store_id' => 'required|exists:stores,id',
        ]);
        Product::create($request->all());
        return redirect()->route('dashboard.products.index')->with('success', 'Product Created Successfully.');
    }

    public function edit(Product $product){
        return view('dashboard.pages.products.edit', [
            'product' => $product,
            'categories' => Category::pluck('name','id'),
            'stores' => Store::pluck('name','id'),
        ]);
    }

    public function update(Request $request, Product $product){
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'store_id' => 'required|exists:stores,id',
        ]);
        $product->update($request->all());
        return redirect()->route('dashboard.products.index')->with('success', 'Product Updated Successfully.');
    }

    public function destroy(Product $product){
        $product->delete();
        return redirect()->route('dashboard.products.index')->with('success', 'Product Deleted Successfully.');
    }
}
