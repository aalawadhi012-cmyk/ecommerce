<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryCotroller; 
use App\Http\Controllers\ProductCotroller;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryCotrollerAdmin;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CartController;
 use App\Http\Controllers\PaymentController;

// ===== صفحات المنتجات والفئات (عام) =====
Route::get("/products/{cat_id?}", [ProductCotroller::class,"GetProduct"])->name('products.user'); // للمستخدم العادي

// صفحة إضافة/تعديل للمستخدم العادي
Route::get("/Addproduct/{id?}", [ProductCotroller::class,"Addproduct"]);
Route::post("/StoreProduct", [ProductCotroller::class,"StoreProduct"]);

// ===== صفحات الفئات =====
Route::get("/categories", [CategoryCotroller::class, "GetAllCategory"]);

// ===== الصفحة الرئيسية (عام) =====
Route::get("/", [CategoryCotroller::class, "index"])->middleware('guest');

// ===== صفحة تسجيل الدخول =====
Route::get('/login', function() {
    return view('login');
})->name('login')->middleware('guest');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.post')
    ->middleware('guest');

// ===== Routes محمية للمستخدمين المسجلين =====
Route::middleware(['auth', 'prevent-back-history'])->group(function () {

    // Dashboard الادمن
    Route::prefix('dashboard')->group(function () {
        Route::get('/index', [DashboardController::class, 'index'])->name('dashboard');

        // منتجات الادمن
        Route::get('products', [ProductCotroller::class, 'AdminProducts'])->name('dashboard.products');
        Route::get('products/add', [ProductCotroller::class, 'AdminAddproduct'])->name('dashboard.products.add');
        Route::get('products/edit/{id}', [ProductCotroller::class, 'AdminAddproduct'])->name('dashboard.products.edit');
        Route::post('products/store', [ProductCotroller::class, 'AdminStoreProduct'])->name('dashboard.products.store');
        Route::delete('products/delete/{id}', [ProductCotroller::class, 'AdminDeleteProduct'])->name('dashboard.products.delete');

        // فئات الادمن
        Route::get('categories', [CategoryCotrollerAdmin::class, 'AdminCategories'])->name('dashboard.categories');
        Route::get('categories/add', [CategoryCotrollerAdmin::class, 'AdminAddCategory'])->name('dashboard.categories.add');
        Route::get('categories/edit/{id}', [CategoryCotrollerAdmin::class, 'AdminAddCategory'])->name('dashboard.categories.edit');
        Route::post('categories/store', [CategoryCotrollerAdmin::class, 'AdminStoreCategory'])->name('dashboard.categories.store');
        Route::delete('categories/delete/{id}', [CategoryCotrollerAdmin::class, 'AdminDeleteCategory'])->name('dashboard.categories.delete');
    });


    // Users
    Route::prefix('users')->group(function () {
        Route::get('/showuser', [UserController::class, 'showUsers'])->name('users.show');
        Route::get('/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/store', [UserController::class, 'store'])->name('users.store');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    // Logout
    Route::post('/logout', function() {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login');
    })->name('logout')->withoutMiddleware('prevent-back-history');

    
});
Route::prefix('customer')->group(function () {
    Route::get('register', [CustomerAuthController::class, 'showRegister'])->name('customer.register');
    Route::post('register', [CustomerAuthController::class, 'register']);

    Route::get('login', [CustomerAuthController::class, 'showLogin'])->name('customer.login');
    Route::post('login', [CustomerAuthController::class, 'login']);

    Route::post('logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');
});

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/add/{id}', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
route::get('/checkout', [PaymentController::class, 'checkout'])->name('checkout');
// web.php

Route::post('/payment-success', [PaymentController::class, 'success'])->name('payment.success');
Route::post('/client/logout', [App\Http\Controllers\ClientAuthController::class, 'logout'])->name('client.logout');
Route::post('/search', [ProductCotroller::class, 'search'])->name('rout_search');
