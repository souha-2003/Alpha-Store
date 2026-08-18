<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoreController extends Controller
{
    //
    public function create() {
        if(Auth::user()->hasStore())
            {
                return redirect()->route('user.store.edit');
            }
        $store = new Store();
        return view('user.pages.store.create', compact('store'));
    }

    // حفظ المتجر
    public function store(Request $request)
    {
        $user = Auth::user();
        if($user->hasStore()){
            return redirect('user.store.edit');
        }

        $data = $request->validate([
            'name'=>'required|string|max:100',
            'description'=>'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);
        $store = new Store();
        $store->name = $data['name'];
        $store->description = $data['description'];
        $store->status = $data['status'];
        $store->save();
        $user->update(['store_id' => $store->id]);
        return redirect()->route('user.dashboard');
    }

    // صفحة تعديل المتجر
    public function edit()
    {
        $store = Auth::user()->store;
        return view('user.pages.store.edit', compact('store')
        );
    }

    // // تحديث المتجر
    public function update(Request $request)
    {
        $store = Auth::user()->store;
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);
        // طريقتين التانية يدوية
        // $store->update([
        //     'name'=>$data->name,
        //     'description'=>$data->description,
        //     'status' => $data->status,
        // ]);
        $store->name = $data['name'];
        $store->description = $data['description'];
        $store->status = $data['status'];
        $store->save();
        return redirect()->route('user.dashboard')->with('success', 'Store updated successfully');
    }

    // حذف المتجر
    public function destroy()
    {
        Auth::user()->store->delete();
        return redirect()->route('user.dashboard')->with('success', 'Store deleted successfully');
    }
}
