<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductCotroller extends Controller
{
    // ===========================
    // دوال المستخدم العادي
    // ===========================
    public function GetProduct ($cat_id=null) {
        if ($cat_id==null) {
            $result = Product::all();
            return view("products", ["resulte" => $result]);
        } else {
            $products = Product::where("category_id", $cat_id)->get();
            return view("products", ["resulte" => $products]);
        }
    }

    public function Addproduct()
    {
        $AllCategories=Category::all();
        return view("Addproduct",["allCategories"=>$AllCategories]);
    }

    public function StoreProduct (Request $request)
    {
        $request->validate([
            "name"=>["required","max:20","unique:products,name","string"],
            "price"=>["required","integer"],
            "quantity"=>["required","integer"],
            "description"=>"required"
        ]);

        $NewProduct= new Product();
        $NewProduct->name=$request->name;
        $NewProduct->price=$request->price;
        $NewProduct->quantity=$request->quantity;
        $NewProduct->description=$request->description;
        $NewProduct->image_path=$request->image_path;
        $NewProduct->category_id=$request->category_id;
        $NewProduct->save();

        return redirect("Addproduct");
    }


    // ===========================
    // دوال الادمن
    // ===========================

    // عرض كل المنتجات للادمن
    public function AdminProducts()
    {
        $allProducts = Product::all();
        return view("dashboard.products", ["resulte" => $allProducts]);
    }

    // صفحة اضافة/تعديل المنتج للادمن
    public function AdminAddproduct($id = null)
    {
        $allCategories = Category::all();

        if($id){
            $product = Product::findOrFail($id);
            return view("dashboard.addproduct", [
                "allCategories" => $allCategories,
                "product" => $product
            ]);
        }

        return view("dashboard.addproduct", ["allCategories" => $allCategories]);
    }

    // حفظ او تعديل المنتج للادمن
    public function AdminStoreProduct(Request $request)
    {
        $id = $request->product_id ?? null;

        $rules = [
            "name" => ["required","max:20","string"],
            "price" => ["required","integer"],
            "quantity" => ["required","integer"],
            "description" => "required",
            "image_path" => ["nullable","image","mimes:jpeg,png,jpg,gif,webp","max:2048"]
        ];

        if($id){
            $rules['name'][] = 'unique:products,name,'.$id;
        } else {
            $rules['name'][] = 'unique:products,name';
            $rules['image_path'][] = 'required';
        }

        $request->validate($rules);

        $product = $id ? Product::findOrFail($id) : new Product();

        $product->name = $request->name;
        $product->price = $request->price;
        $product->quantity = $request->quantity;
        $product->description = $request->description;
        $product->category_id = $request->category_id;

        if($request->hasFile('image_path')){
            if($id && file_exists(public_path($product->image_path))){
                unlink(public_path($product->image_path));
            }

            $image = $request->file('image_path');
            $name = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('assets/img/products'), $name);
            $product->image_path = 'assets/img/products/'.$name;
        }

        $product->save();

        $msg = $id ? 'تم تعديل المنتج بنجاح!' : 'تم إضافة المنتج بنجاح!';
        return redirect()->route('dashboard.products')->with('success', $msg);
    }

    // حذف المنتج للادمن
    public function AdminDeleteProduct($id)
    {
        $product = Product::findOrFail($id);

        if(file_exists(public_path($product->image_path))){
            unlink(public_path($product->image_path));
        }

        $product->delete();
        return redirect()->back()->with('success','تم حذف المنتج بنجاح!');
    }
        public function search(Request $request){
        $search_product=product::where('name','like','%'.$request->searchkey.'%')->get();
        // dd($search_product);

        return view('products',['resulte'=>$search_product]);
    }

}
