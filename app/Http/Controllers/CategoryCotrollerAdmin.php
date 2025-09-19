<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryCotrollerAdmin extends Controller
{
    // عرض كل الفئات للادمن
    public function AdminCategories()
    {
        $allCategories = Category::all();
        return view('dashboard.categories', ["categories" => $allCategories]);
    }

    // صفحة إضافة/تعديل الفئة
    public function AdminAddCategory($id = null)
    {
        if($id){
            $category = Category::findOrFail($id);
            return view('dashboard.addcategory', ["category" => $category]);
        }
        return view('dashboard.addcategory');
    }

    // حفظ/تعديل الفئة
    public function AdminStoreCategory(Request $request)
    {
        $id = $request->category_id ?? null;

        $rules = [
            "name" => ["required", "string", "max:50"],
            "description" => ["required", "string"],
            "image_path" => ["nullable", "image", "mimes:jpeg,png,jpg,gif,webp", "max:2048"]
        ];

        if($id){
            $rules['name'][] = 'unique:categories,name,'.$id;
        } else {
            $rules['name'][] = 'unique:categories,name';
        }

        $request->validate($rules);

        $category = $id ? Category::findOrFail($id) : new Category();
        $category->name = $request->name;
        $category->description = $request->description;

        // معالجة الصورة
        if($request->hasFile('image_path')){
            // حذف الصورة القديمة إذا موجودة
            if($id && $category->image_path && file_exists(public_path($category->image_path))){
                unlink(public_path($category->image_path));
            }
            $image = $request->file('image_path');
            $name = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('assets/img/categories'), $name);
            $category->image_path = 'assets/img/categories/'.$name;
        } else if(!$id){
            // صورة افتراضية للإضافة الجديدة
            $category->image_path = 'assets/img/categories/screens.jpg';
        }

        $category->save();

        $msg = $id ? 'تم تعديل الفئة بنجاح!' : 'تم إضافة الفئة بنجاح!';
        return redirect()->route('dashboard.categories')->with('success', $msg);
    }

    // حذف الفئة
    public function AdminDeleteCategory($id)
    {
        $category = Category::findOrFail($id);
        if($category->image_path && file_exists(public_path($category->image_path))){
            unlink(public_path($category->image_path));
        }
        $category->delete();
        return redirect()->back()->with('success','تم حذف الفئة بنجاح!');
    }
}
