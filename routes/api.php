<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{RoleController, ManufacturerInquiryController, CartController , OrderController, UserController, ProductController, CategoryController, InquiryController, QuantityDiscountsTierController, MenuController, CouponController, ProductRatingController, SettingController };
use App\Http\Controllers\Auth\ApiAuthController;
use App\Models\Inquiry;
use App\Http\Controllers\PaymentController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group(['middleware' => ['cors', 'json.response']], function () {
    Route::post('/login', [ApiAuthController::class, 'login']);
	Route::post('/verify-email', [ApiAuthController::class, 'verifyEmail']);

	Route::post('/forgot-password', [ApiAuthController::class, 'apiForgotPassword']);
	Route::post('/reset-password-login', [ApiAuthController::class, 'resetPassword']);
    Route::post('/register', [ApiAuthController::class, 'register']);
    Route::put('/updateprofile', [ApiAuthController::class, 'updateprofile']);
	Route::get('/categories-parents', [CategoryController::class, 'getParents']);
	Route::get('/categories-childs', [CategoryController::class, 'getChilds']);
// In api.php or web.php
Route::get('products-by-category/{categorySlug}', [ProductController::class, 'getProductsByCategory']);
Route::post('/search', [ProductController::class, 'searchApi']);
Route::post('/products/suggestions', [ProductController::class, 'productSuggestions']);
Route::get('/product/show/{id}', [ProductController::class, 'getProductById']); // for detail page
Route::get('/product/varitions/show/{id}', [ProductController::class, 'getProductVariationImageById']); // for detail page Images
Route::get('product-show/{categorySlug?}', [ProductController::class, 'productShow']);
Route::post('cart-api', [CartController::class, 'cartApi']);
Route::get('show-cart-api', [CartController::class, 'show_cart']);
Route::apiResource('contact-manufacturers', ManufacturerInquiryController::class);
Route::apiResource('contact-us', InquiryController::class);


});


Route::group(['middleware' => ['cors', 'json.response', 'auth:api']], function () {
	Route::post('/logout', [ApiAuthController::class, 'logout']);
	Route::put('/updateprofile', [ApiAuthController::class, 'updateprofile']);
	Route::apiResource('roles', RoleController::class);
	Route::apiResource('user', UserController::class);
	Route::apiResource('products', ProductController::class);
	Route::apiResource('quantity-discounts-tiers', QuantityDiscountsTierController::class);
	Route::apiResource('categories', CategoryController::class);
	Route::apiResource('orders', OrderController::class);
	Route::apiResource('inquiries', InquiryController::class);
	Route::apiResource('menus', MenuController::class);
	Route::get('menuitems/{menu}', [MenuController::class, 'menuitems']);
	Route::apiResource('coupons', CouponController::class);
	Route::apiResource('reviews', ProductRatingController::class);
	Route::get('/discounts', [ProductController::class, 'getDiscountedProducts']);

	Route::get('/duplicate/products/{product}', [ProductController::class, 'duplicate']);
	Route::post('/deleteall/products', [ProductController::class, 'deleteall']);

	Route::post('/deleteall/inquiries', [InquiryController::class, 'deleteall']);

	Route::apiResource('settings', SettingController::class);

	Route::post('custom/upload-home-images', [SettingController::class, 'uploadHomeImage']);
	Route::post('custom/upload-image', [ProductController::class, 'uploadImage']);

	Route::get('/dashboard-calculations', [SettingController::class, 'dashboard_calculations']);
});
Route::group(['middleware' => ['auth:api']], function () {
    Route::get('/me', function (Request $request) {
        $notificationsCount = $request->user()->unreadNotifications()->count();
        $user = $request->user();
        $user->notification_count = $notificationsCount;
        return $user;
    });
});
Route::middleware('auth:api')->get('/notifications', function (Request $request) {
    $notifications = $request->user()->notifications()->paginate(50);
    // $request->user()->notifications()->paginate(50)->markAsRead();
    return $notifications;
});