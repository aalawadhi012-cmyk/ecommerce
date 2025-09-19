<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;

class CartController extends Controller
{
    // إضافة منتج للسلة
    public function addToCart(Request $request, $productId)
    {
        if (!auth('customer')->check()) {
            // حفظ المنتج المطلوب إضافته ثم توجيه العميل لصفحة Login
            session(['next_product_id' => $productId]);
            return redirect()->route('customer.login');
        }

        $cartItem = Cart::where('customer_id', auth('customer')->id())
            ->where('product_id', $productId)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += 1;
            $cartItem->save();
        } else {
            Cart::create([
                'customer_id' => auth('customer')->id(),
                'product_id' => $productId,
                'quantity' => 1,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Product added to cart!');
    }

    // عرض السلة
    public function index()
    {
        $cartItems = Cart::with('product')->where('customer_id', auth('customer')->id())->get();
        return view('cart.index', compact('cartItems'));
    }

    public function checkout()
{
    $cartItems = Cart::with('product')
        ->where('customer_id', auth('customer')->id())
        ->get();

    return view('cart.checkout', compact('cartItems'));
}

}
