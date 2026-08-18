<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Translation;
use App\Rules\FilterRule;
use Illuminate\Http\Request;


class CategoriesController extends Controller
{
    //
    public function index(){
        // $categories = Category::all();
        // return view('dashboard.pages.categories.index' , compact('categories'));

        // Filter
        $request = request();
        $query = Category::query();
        $name = $request->query('name');
        $status = $request->query('status');

        if($name){
            $query->where('name','like',"%$name%");
        }

        if($status){
            $query->where('status',$status);
        }

        return view('dashboard.pages.categories.index',
        [
            'categories' => $query->withCount('products')->paginate(5),
        ]);
    }

    public function create(){
        $category = new Category();
        return view('dashboard.pages.categories.create', [
            'category' => $category,
        ]);
    }

    public function store(Request $request){
        $request->validate([
            // 'name' => 'required',
            // 'slug' => 'required',

            // 'name' => 'required | max:20 | min:5',
            // 'name' => 'required | between:2,20',

            'name' =>[
                'required',
                'between:4,50',
                'unique:categories,name',

                // method 1 for Custom Validate
                // function($attribute, $value, $fail){
                //     if($value === 'bar'){
                //         return $fail('bar is not allowed');
                //     }
                // }

                // method 2 for Custom Validate
                // new FilterRule(),

                // method 3 for Custom Validate
                'filter',

            ],

            'description' =>[
                // 'required',
                // 'min:1',
                // 'max:255',
            ],
        ]);


        $category = new Category();
        $category->name = $request->name;
        $category->slug = $category->name;
        $category->description = $request->description;
        $category->status = $request->status;
        $category->save();
        return redirect()->route('dashboard.categories.index') ->with('success','Category Created Successfully');
    }

    public function edit($id){
        $category = Category::find($id);
        return view('dashboard.pages.categories.edit' , [
            'category' => $category,
        ]);
    }

    public function update(Request $request, $id){

        // هدول انا ضفتن
        $request->validate([
            'name' => [
                'required',
                'max:20',
                'min:4',
                // 'unique:categories,name', // error
            ],

            'description' =>[
                // 'required',
                // 'between:4,50',
            ],

        ]);

        $category = Category::find($id);

        $oldName = $category->name;
        $oldDescription = $category->description;

        $category->name = $request->name;
        $category->slug = $category->name;
        $category->description = $request->description;
        $category->status = $request->status;
        $category->save();

        if($oldName != $category->name){
            $category->renameTranslationKey($oldName, $category->name);
        }

        if($oldDescription != $category->description){
            $category->renameTranslationKey($oldDescription, $category->description);
        }

        // return redirect('/categories/index');
        // return redirect()->route('categories.index') ->with('info','Category Updated Successfully'); // الصح السطر الفوق غلط
        return redirect()->route('dashboard.categories.index') ->with('success','Category Updated Successfully'); // الصح السطر الفوق غلط
    }

    public function destroy($id){
        $category = Category::find($id);
        $category->deleteTranslationsFromJson();
        $category->delete();
        // return redirect(route('categories.index')) ->with('danger','Category Deleted Successfully');
        return redirect(route('dashboard.categories.index')) ->with('success','Category Deleted Successfully');
    }

}
