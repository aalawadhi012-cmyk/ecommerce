<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $usersCount = User::count();
        $categoriesCount = Category::count();
        $productsCount = Product::count();

        return view('dashboard.index', compact('usersCount', 'categoriesCount', 'productsCount'));
    }

    public function products() {
        $products = Product::all();
        return view('dashboard.products', compact('products'));
    }

    public function categories() {
        $categories = Category::all();
        $products = Product::all();
        return view('dashboard.categories', compact('categories','products'));
    }
}
