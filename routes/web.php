<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductImageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (GUEST + USER CAN VIEW)
|--------------------------------------------------------------------------
*/

// Home page (products listing / welcome)
Route::get('/', [ProductController::class, 'welcome'])->name('home');

// Product detail page (ALL USERS CAN SEE)
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

// Category products
Route::get('/category/{slug}', [CategoryController::class, 'products'])
    ->name('category.products');

// Search
Route::get('/ajax-search', [ProductController::class, 'ajaxSearch']);
Route::get('/search', [ProductController::class, 'searchPage'])->name('search.page');

// Product review (login user)
Route::post('/product/{id}/review', [ProductController::class, 'storeReview']);
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('product.show');


/*
|--------------------------------------------------------------------------
| AUTH ROUTES (LOGGED IN USERS)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Dashboard redirect (role based)
    Route::get('/dashboard', function () {

        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('home');

    })->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CART (only logged in users)
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/update-qty/{id}', [CartController::class, 'updateQty']);
});


/*
|--------------------------------------------------------------------------
| ADMIN ONLY ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    // Admin dashboard
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    // CRUD MASTER
    Route::resource('users', UserController::class);
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('brands', BrandController::class);

    // AJAX subcategory loader for product form
    Route::get('/get-subcategories/{id}', [CategoryController::class, 'getSubcategories']);

    // Product Images
    Route::post('/products/{product}/images', [ProductImageController::class, 'store'])
        ->name('products.images.store');

    Route::delete('/products/{product}/images/{image}', [ProductImageController::class, 'destroy'])
        ->name('products.images.destroy');

    Route::patch('/products/{product}/images/{image}/primary', [ProductImageController::class, 'setPrimary'])
        ->name('products.images.setPrimary');

    Route::patch('/products/{product}/images/sort', [ProductImageController::class, 'updateSortOrder'])
        ->name('products.images.sort');
});


/*
|--------------------------------------------------------------------------
| AUTH FILE (BREEZE / JETSTREAM)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/checkout',[CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/place',[CheckoutController::class, 'placeOrder'])->name('checkout.place');
    Route::post('/checkout/razorpay/order',[CheckoutController::class, 'createRazorpayOrder'])->name('checkout.razorpay.order');
});


// ________________________________________
/* Resource route (Admin panel / CRUD) */
Route::resource('orders', OrderController::class);

/* Dashboard export */
Route::get('/dashboard/export', [DashboardController::class, 'export'])
    ->name('dashboard.export');

/* USER Orders page (ONLY THIS for profile) */
Route::get('/my-orders', [OrderController::class, 'myOrders'])
    ->middleware('auth')
    ->name('my.orders');
    

    Route::resource('stock', StockController::class);

require __DIR__.'/auth.php';