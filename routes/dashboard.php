<?php

use App\Http\Controllers\Dashboard\StoreSettingsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\ProductsController;
use App\Http\Controllers\Dashboard\CategoriesController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\OrdersController;
use App\Http\Controllers\dashboard\ProfileController;
use App\Models\User;

Route::get('/force-login', function () {
    $user = User::where('role', 'admin')->first(); // أو vendor
    Auth::login($user);
    return "تم تسجيل دخولك كـ " . $user->name;
});

Route::get('/test-me', function () {
    return "الراوتس تعمل!";
});
Route::group([
    'middleware' => ['auth', 'role:admin,vendor'],
    'as' => 'dashboard.',
    'prefix' => 'dashboard',

], function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        //Route::get('/stores', [StoreController::class]);
    });

    Route::middleware('role:vendor')->group(function () {
        Route::get('/my-products', [ProductsController::class]);
    });


    Route::get('categories/trash', [CategoriesController::class, 'trash'])
        ->name('categories.trash');
    Route::put('categories/{category}/restore', [CategoriesController::class, 'restore'])
        ->name('categories.restore')->withTrashed();
    Route::delete('categories/{category}/force-delete', [CategoriesController::class, 'forceDelete'])
        ->name('categories.force-delete');

    Route::resource('/categories', CategoriesController::class);
    Route::resource('/products', ProductsController::class);
    Route::resource('orders', OrdersController::class)->only(['index', 'show', 'update']);

    Route::get('store/settings', [StoreSettingsController::class, 'edit'])->name('stores.edit');
    Route::patch('store/settings', [StoreSettingsController::class, 'update'])->name('stores.update');
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});
