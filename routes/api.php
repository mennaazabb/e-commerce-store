<?php

// use App\Http\Controllers\Api\AccessTokensController;
// use App\Http\Controllers\api\NotificationsController;
// use App\Http\Controllers\Api\ProductsController;
// use App\Http\Controllers\Api\AuthController;
// use App\Http\Controllers\Api\CartController;
// use App\Http\Controllers\Api\CheckoutController;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Route;

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

//Route::apiResource('products', ProductsController::class);
//oute::get('/cart', [CartController::class, 'index']);
//Route::post('/cart', [CartController::class, 'store']);
//Route::put('/cart/{product}', [CartController::class, 'update']);
//Route::delete('/cart/{product}', [CartController::class, 'destroy']);
//Route::delete('/cart', [CartController::class, 'empty']);


//Route::post('/checkout', [CheckoutController::class, 'store']);

// Route::middleware('auth:sanctum')->group(function () {
//     Route::get('notifications', [NotificationsController::class, 'index']);
//     Route::patch('notifications/{id}/read', [NotificationsController::class, 'markAsRead']);
// });


// Route::post('/register/customer', [AuthController::class, 'registerCustomer']);
// Route::post('/register/vendor', [AuthController::class, 'registerVendor']);
// Route::post('/login', [AuthController::class, 'login']);

// Route::middleware('auth:sanctum')->group(function () {
//     Route::post('/logout', [AuthController::class, 'logout']);
// });

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\NotificationsController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductsController;
use App\Http\Controllers\api\VendorOrdersController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. Public Routes (الراوتس العامة - لا تحتاج توكن)
|--------------------------------------------------------------------------
*/

// --- المنتجات (Products) ---
// الجميع يشاهد القائمة والتفاصيل
Route::get('products', [ProductsController::class, 'index']);
Route::get('products/{product}', [ProductsController::class, 'show']);

// --- السلة (Cart) ---
// الزوار والمسجلين يستخدمون السلة
Route::prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'index']);
    Route::post('/', [CartController::class, 'store']);
    Route::put('/{product}', [CartController::class, 'update']);
    Route::delete('/{product}', [CartController::class, 'destroy']);
    Route::delete('/', [CartController::class, 'empty']);
});

// --- الدفع وتتبع الطلب (Checkout & Tracking) ---
//Route::post('/checkout', [CheckoutController::class, 'store']);
// هذا الراوت هو الذي يستقبله الرابط المرسل في الإيميل (تتبع الزائر)
Route::get('orders/{number}', [OrderController::class, 'show']);

// --- المصادقة (Authentication) ---
Route::post('/register/customer', [AuthController::class, 'registerCustomer']);
Route::post('/register/vendor', [AuthController::class, 'registerVendor']);
Route::post('/login', [AuthController::class, 'login']);


/*
|--------------------------------------------------------------------------
| 2. Protected Routes (الراوتس المحمية - تحتاج توكن Sanctum)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // بيانات المستخدم وتسجيل الخروج
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);

    // --- قسم الزبون (Customer Area) ---
    // أي رابط يبدأ بـ customer/
    Route::prefix('customer')->group(function () {
        // قائمة طلباتي السابقة
        Route::get('orders', [OrderController::class, 'index']);

        // نظام الإشعارات (الجرس)
        Route::get('notifications', [NotificationsController::class, 'index']);
        Route::patch('notifications/{id}/read', [NotificationsController::class, 'markAsRead']);
    });
});

// --- قسم البائع (Vendor Area) ---
// سنستخدم لاحقاً Middleware هنا للتأكد أنه بائع
Route::middleware(['auth:sanctum', 'role:vendor,admin'])->prefix('vendor')->group(function () {
    // إدارة المنتجات (إضافة، تعديل، حذف)
    Route::post('products', [ProductsController::class, 'store']);
    Route::put('products/{product}', [ProductsController::class, 'update']);
    Route::delete('products/{product}', [ProductsController::class, 'destroy']);

    // هنا سنضيف لاحقاً VendorOrdersController لإدارة المبيعات
    Route::get('orders', [VendorOrdersController::class, 'index']);
    Route::patch('orders/{id}/status', [VendorOrdersController::class, 'updateStatus']);
});
