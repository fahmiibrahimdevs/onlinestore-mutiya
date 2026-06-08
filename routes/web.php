<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| CUSTOMER PAGES
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home.index');

Route::get('/about', [HomeController::class, 'about'])->name('home.about');

Route::get('/contact', [HomeController::class, 'contact'])->name('home.contact');

Route::get('/products', [HomeController::class, 'products'])->name('home.products');


/*
|--------------------------------------------------------------------------
| PRODUCT SEARCH / SORT / FILTER
|--------------------------------------------------------------------------
*/

Route::get('/products/search', [HomeController::class, 'searchProducts'])->name('products.search');

Route::get('/products/price/{order}', [HomeController::class, 'filterPrice'])->name('products.price');

Route::get('/products/latest', [HomeController::class, 'sortLatest'])->name('products.latest');

Route::get('/products/name', [HomeController::class, 'sortName'])->name('products.name');


/*
|--------------------------------------------------------------------------
| CART CUSTOMER
|--------------------------------------------------------------------------
*/

Route::post('/cart/add/{id}', [HomeController::class, 'addToCart'])->name('cart.add');

Route::get('/cart', [HomeController::class, 'cart'])->name('cart.index');

Route::post('/cart/update/{id}', [HomeController::class, 'updateCart'])->name('cart.update');

Route::post('/cart/remove/{id}', [HomeController::class, 'removeCart'])->name('cart.remove');

Route::post('/checkout', [HomeController::class, 'checkout'])->name('cart.checkout');

Route::get('/order/confirmation', [HomeController::class, 'orderConfirmation'])->name('order.confirmation');

/*
|--------------------------------------------------------------------------
| ADMIN LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [HomeController::class, 'adminLoginPage'])->name('admin.login');

Route::post('/admin/login', [HomeController::class, 'adminLogin'])->name('admin.login.submit');

Route::post('/admin/logout', [HomeController::class, 'adminLogout'])->name('admin.logout');


/*
|--------------------------------------------------------------------------
| ADMIN PRODUCTS CRUD
|--------------------------------------------------------------------------
*/

Route::get('/admin/products', [HomeController::class, 'adminProducts'])->name('admin.products');

Route::get('/admin/products/create', [HomeController::class, 'create'])->name('home.create');

Route::post('/admin/products/store', [HomeController::class, 'store'])->name('home.store');

Route::get('/admin/products/{id}/edit', [HomeController::class, 'edit'])->name('home.edit');

/*
    Pakai POST supaya update product tidak error/404.
    Jadi di edit.blade.php tidak perlu @method('PUT').
*/
Route::post('/admin/products/{id}/update', [HomeController::class, 'update'])->name('home.update');

Route::delete('/admin/products/{id}/delete', [HomeController::class, 'delete'])->name('home.delete');
