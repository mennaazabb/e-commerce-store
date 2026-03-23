<?php

namespace App\Observers;

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class CartObserver
{
    /**
     * Handle the Cart "created" event.
     */
    public function creating(Cart $cart): void
    {
        // $cookie_id = Cookie::get('cart_id');
        // if (!$cookie_id) {
        //     $cookie_id = Str::uuid();
        //     Cookie::queue('cart_id', $cookie_id, 30 * 24 * 60);
        // }

        // $cart->cookie_id = $cookie_id;

        // إذا كان الحقل cookie_id فارغاً، قم بإنشاء واحد
        if (empty($cart->cookie_id)) {
            // نحاول نجيب الـ ID من الكوكيز (عشان الويب يفضل شغال)
            $cookie_id = Cookie::get('cart_id');

            // لو مفيش كوكيز (يعني ده موبايل أو زائر جديد)، ننشئ ID جديد
            if (!$cookie_id) {
                $cookie_id = Str::uuid();
                Cookie::queue('cart_id', $cookie_id, 30 * 24 * 60);
            }

            $cart->cookie_id = $cookie_id;
        }
        // أما إذا كان cookie_id ممتلئاً (جاء من الـ Repository)، فلا تفعل شيئاً
    }
    public function created(Cart $cart): void
    {

    }

    /**
     * Handle the Cart "updated" event.
     */
    public function updated(Cart $cart): void
    {
        //
    }

    /**
     * Handle the Cart "deleted" event.
     */
    public function deleted(Cart $cart): void
    {
        //
    }

    /**
     * Handle the Cart "restored" event.
     */
    public function restored(Cart $cart): void
    {
        //
    }

    /**
     * Handle the Cart "force deleted" event.
     */
    public function forceDeleted(Cart $cart): void
    {
        //
    }
}
