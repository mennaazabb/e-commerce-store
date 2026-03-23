<?php

namespace App\Providers;

use App\Events\OrderCreated;
use App\Interfaces\PaymentGatewayInterface;
use App\Listeners\SendOrderCreatedNotification;
use App\Repositories\Cart\CartModelRepository;
use App\Repositories\Cart\CartRepository;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use PaymobPaymentService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */

    protected $policies = [
        \App\Models\Product::class => \App\Policies\ProductPolicy::class,
    ];

    public function register(): void
    {

        // $this->app->bind('cart', function () {
        //     return new CartModelRepository();
        // })
        $this->app->bind(CartRepository::class, function () {
            return new CartModelRepository();
        });;

        $this->app->bind(PaymentGatewayInterface::class, PaymobPaymentService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Route::middleware('api')
            ->prefix('api')
            ->group(base_path('routes/api.php'));

        // تحميل Web Routes (اختياري لو هتستخدم web.php)
        Route::middleware('web')
            ->group(base_path('routes/web.php'));

        Validator::extend('filter', function ($attribute, $value, $params) {
            return !in_array(strtolower($value), $params);
        }, 'the value is prohibited!');

        Paginator::useBootstrapFive();
        //JsonResource::withoutWrapping();

        Event::listen(
            OrderCreated::class,
            SendOrderCreatedNotification::class
        );

        // تعريف بوابة: هل هذا المستخدم مسؤول (Admin)؟
        Gate::define('admin-only', function ($user) {
            return $user->role === 'admin';
        });

        Gate::define('dashboard.view', function ($user) {
            return true; // متاح للكل
        });

        Gate::define('categories.view', function ($user) {
            return $user->role === 'admin'; // للأدمن فقط
        });

        Gate::define('products.view', function ($user) {
            return true; // متاح للكل (لكن الفلترة ستكون في الكنترولر)
        });
        Gate::define('orders.view', function ($user) {
            return true; // متاح للكل (لكن الفلترة ستكون في الكنترولر)
        });
        Gate::define('store.update', function ($user) {
            return true; // متاح للكل (لكن الفلترة ستكون في الكنترولر)
        });
        Gate::define('store.view', function ($user) {
            return $user->isVendor(); // متاح للكل (لكن الفلترة ستكون في الكنترولر)
        });
    }
}
