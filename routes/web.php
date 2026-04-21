<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProductRatingController;
use App\Http\Controllers\YupooController;


Route::get('/backend/{any?}', function () {
    return view('backend');
})->where('any', '.*');


Route::get('/start-yupoo-scraping', [YupooController::class, 'start']);

// Auth::logout();
Route::middleware(['guest'])->group(function () { 
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    Route::get('forget-password', function () { return view('frontend.auth.forgetpass'); })->name('forget.password.get');
    Route::post('forget-password', [AuthController::class, 'submitForgetPasswordForm'])->name('forget.password.post'); 
    Route::get('reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('reset.password.get');
    Route::post('reset-password', [AuthController::class, 'submitResetPasswordForm'])->name('reset.password.post');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/cart', [MainController::class, 'cart'])->name('cart.index'); 
    Route::post('/cart-add', [MainController::class, 'cartAddNormal'])->name('cart.add');
    Route::post('/cart-update-qty/{key}', [MainController::class, 'cartUpdateQty'])->name('cart.update.qty');
    Route::get('/cart-add/{cart_key}', [MainController::class, 'cartdeleteproduct'])->name('cart.delete');
    Route::any('/checkout', [MainController::class, 'checkout'])->name('checkout.index'); 
    //Profile
    Route::get('/profile', [MainController::class, 'profile'])->name('profile.show');
    Route::post('/profile', [MainController::class, 'profileUpdate'])->name('profile.update');
    Route::post('/profile/changepassword', [MainController::class, 'changepassword'])->name('profile.changepassword');


    Route::get('/logout',  [AuthController::class, 'logout'])->name('logout');

    Route::post('/order', [MainController::class, 'order'])->name('cart.order');
    Route::get('/product/review/{slug}', [ProductRatingController::class, 'product_review'])->name('review');
    Route::post('/store_review', [ProductRatingController::class, 'store_review'])->name('store.review');
});
Route::get('/product/allreviews/{slug}', [ProductRatingController::class, 'allproduct_review'])->name('allreviews');

Route::get('/', [MainController::class, 'home'])->name('/'); 
Route::get('/shop', [MainController::class, 'shop'])->name('shop'); 
Route::get('/trending', [MainController::class, 'trending'])->name('trending'); 
Route::get('/product/{slug}', [MainController::class, 'product'])->name('product'); 
Route::get('/sp/product-variantcheck/{product}', [MainController::class, 'normalProductVariantCheck'])->name('products.normal.variantcheck');

// Filter
// Route::post('/filter_shop', [MainController::class, 'filter_shop'])->name('filter.shop'); 
Route::post('/filter_shop', [MainController::class, 'filter_shop2'])->name('filter.shop'); 

//Search
Route::post('/search', [MainController::class, 'search'])->name('search'); 

// StripeUI
Route::get('payment-link-ui/{order_number}', [MainController::class, 'payment_now_ui'])->name('payment-link-ui');
// Thank you page after payment
Route::get('/thankyou/{order_number}', [MainController::class, 'thankyou'])->name('payment.thankyou');
Route::get('/pay/{order_number}', [PaymentController::class, 'index_error'])->name('pay.index_error');

