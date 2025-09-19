<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
class CategoryCotroller extends Controller
{
  public  function GetAllCategory()
{

$categories=Category::all();
$Products=Product::all();
return view("categories",["categories"=>$categories,"Products"=>$Products]);

}
public function index ()
{
$result=Category::all();
return view("welcome",["re"=>$result]);

}



}

