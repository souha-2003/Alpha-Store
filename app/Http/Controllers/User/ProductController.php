<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Category;
use App\Models\Store;
class ProductController extends Controller
{
    //
    public function index(Request $request){
        $store_id = Auth::user()->store_id;
        $query = Product::query()->where('store_id', $store_id)->with('category');
        if($name = $request->query('name')){
            $query->where('name', 'like', "%$name%");
        }

        if($status = $request->query('status')){
            $query->where('status', $status);
        }
        $products = $query->latest()->paginate(10);
        return view('user.pages.products.index', compact('products'));
    }

    public function create(){
        $product = new Product();
        $categories = Category::where('status', 'active')->pluck('name', 'id');
        return view('user.pages.products.create', compact('product', 'categories'));
    }

    public function store(Request $request){
        $store = Auth::user()->store;
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);
        // الطريقتين صح
        // Product::create([
        //     'name' => $data['name'],
        //     'category_id' => $data['category_id'],
        //     'price' => $data['price'],
        //     'description' => $data['description'],
        //     'status' => $data['status'],
        //     'store_id' => $store->id,
        // ]);

        $product = new Product();
        $product->fill([
            'name' => $data['name'],
            'category_id' => $data['category_id'],
            'price' => $data['price'],
            'description' => $data['description'],
            'status' => $data['status'],
            'store_id' => $store->id,
        ]);

        $product->save();
        return redirect()->route('user.products.index')->with('success', 'Product created successfully');
    }

    public function edit(Product $product){
        $this->authorizeProduct($product);
        $categories = Category::where('status', 'active')->pluck('name', 'id');
        return view('user.pages.products.edit', compact('product', 'categories'));       
    }

    public function update(Request $request, Product $product){
        $this->authorizeProduct($product);
        // ماضروري نحطه ونسنده تحت لانه هو نفسه لما انشئناه انعطى قيمة ومارح تتغير
        $store = Auth::user()->store;
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $product->update([
            'name' => $data['name'],
            'category_id' => $data['category_id'],
            'price' => $data['price'],
            'description' => $data['description'],
            'status' => $data['status'],
            'store_id' => $store->id,
        ]);

        return redirect()->route('user.products.index')->with('success', 'Product updated successfully');
    }

    public function destroy(Product $product){
        $this->authorizeProduct($product);
        $product->delete();
        return redirect()->route('user.products.index')->with('success', 'Product deleted successfully');
    } 

    private function authorizeProduct(Product $product){
        if($product->store_id != Auth::user()->store_id){
            abort(404);
        }
    }

}

