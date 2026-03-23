<?php

namespace App\Repositories\Cart;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class CartModelRepository implements CartRepository
{
    protected $items;
    protected ?string $currentCartId = null;

    public function __construct()
    {
        $this->items = collect([]);
    }

    /**
     * جلب الفلتر المناسب (user_id أو cookie_id)
     * تم تحسينها لتعمل بشكل صحيح في نفس الـ Request للزائر
     */
    protected function getFilter(): array
    {
        // 1. التحقق من وجود مستخدم مسجل (Sanctum أو Session)
        $user = auth('sanctum')->user() ?? Auth::user();

        if ($user) {
            $this->handleMergeOnAccess($user->id);
            return ['user_id' => $user->id];
        }

        // 2. منطق الزائر: البحث عن الكوكي في 3 مستويات لضمان عدم التكرار
        $cookieId = $this->resolveCookieId();

        return ['cookie_id' => $cookieId];
    }

    /**
     * تحديد الـ Cookie ID بدقة عالية
     */
    protected function resolveCookieId(): string
    {
        // أ. البحث في الذاكرة الحالية للكائن
        if ($this->currentCartId) {
            return $this->currentCartId;
        }

        // ب. البحث في الكوكيز المرسلة من المتصفح
        $cookieId = Cookie::get('cart_id');

        // ج. البحث في الكوكيز التي تم وضعها في الطابور (Queue) ولم تُرسل بعد
        if (!$cookieId) {
            $queued = collect(Cookie::getQueuedCookies())->first(fn($c) => $c->getName() === 'cart_id');
            $cookieId = $queued ? $queued->getValue() : null;
        }

        // د. إذا لم يوجد، ننشئ واحد جديد
        if (!$cookieId) {
            $cookieId = Str::uuid()->toString();
            Cookie::queue('cart_id', $cookieId, 60 * 24 * 30); // 30 يوم
        }

        $this->currentCartId = $cookieId;
        return $cookieId;
    }

    /**
     * دمج السلة تلقائياً عند أول وصول للمستخدم
     */
    protected function handleMergeOnAccess(int $userId): void
    {
        $cookieId = Cookie::get('cart_id');
        if ($cookieId) {
            // تحديث السجلات التي تنتمي للكوكي وربطها بالمستخدم
            // ملاحظة: يفضل استخدام منطق mergeCartAfterLogin إذا أردت منع تكرار المنتجات
            Cart::where('cookie_id', $cookieId)
                ->whereNull('user_id')
                ->update(['user_id' => $userId, 'cookie_id' => null]);

            Cookie::queue(Cookie::forget('cart_id'));
        }
    }

    public function get(): Collection
    {
        if (!$this->items->count()) {
            $this->items = Cart::with('product')
                ->where($this->getFilter())
                ->get();
        }
        return $this->items;
    }

    public function add(Product $product, $quantity = 1)
    {
        $filter = $this->getFilter();

        $item = Cart::where($filter)
            ->where('product_id', $product->id)
            ->first();

        if ($item) {
            $item->increment('quantity', $quantity);
        } else {
            $item = Cart::create(array_merge($filter, [
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]));
        }

        $this->refreshCache();
        return $item->load('product');
    }

    public function update(Product $product, $quantity)
    {
        Cart::where($this->getFilter())
            ->where('product_id', $product->id)
            ->update(['quantity' => $quantity]);

        $this->refreshCache();
    }

    public function delete(Product $product)
    {
        Cart::where($this->getFilter())
            ->where('product_id', $product->id)
            ->delete();

        $this->refreshCache();
    }

    public function empty()
    {
        Cart::where($this->getFilter())->delete();
        $this->refreshCache();
    }

    public function total(): float
    {
        return (float) $this->get()->sum(function ($item) {
            // يفترض وجود سعر في موديل المنتج أو Total Accessor في موديل السلة
            return $item->quantity * ($item->product->price ?? 0);
        });
    }

    /**
     * تفريغ الكاش الداخلي لضمان تحديث البيانات في الطلب الحالي
     */
    protected function refreshCache(): void
    {
        $this->items = collect([]);
        $this->get();
    }

    /**
     * دالة دمج احترافية تمنع تكرار المنتجات (تستخدم عند تسجيل الدخول)
     */
    public function mergeCartAfterLogin(string $guestCartId, int $userId): void
    {
        $guestItems = Cart::where('cookie_id', $guestCartId)->get();

        foreach ($guestItems as $guestItem) {
            $existingItem = Cart::where('user_id', $userId)
                ->where('product_id', $guestItem->product_id)
                ->first();

            if ($existingItem) {
                $existingItem->increment('quantity', $guestItem->quantity);
                $guestItem->delete();
            } else {
                $guestItem->update(['user_id' => $userId, 'cookie_id' => null]);
            }
        }
        $this->refreshCache();
    }
}