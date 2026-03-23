<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    // 1. مين يقدر يشوف قايمة المنتجات؟ → الكل (حتى الزائر)
    public function viewAny(?User $user): bool
    {
        return true;
    }

    // 2. مين يقدر يشوف منتج واحد؟ → الكل
    public function view(?User $user, Product $product): bool
    {
        return true;
    }

    // 3. مين يقدر يضيف منتج جديد؟ → البائع أو الأدمن بس
    public function create(User $user): bool
    {
        return $user->role === 'vendor' || $user->role === 'admin';
    }

    // 4. مين يقدر يعدل منتج؟ → الأدمن أو البائع لو المنتج بتاعه
    public function update(User $user, Product $product): bool
    {
        return $user->role === 'admin' ||
            ($user->role === 'vendor' && $user->store_id === $product->store_id);
    }

    // 5. مين يقدر يمسح منتج؟ → نفس الشروط
    public function delete(User $user, Product $product): bool
    {
        return $user->role === 'admin' ||
            ($user->role === 'vendor' && $user->store_id === $product->store_id);
    }
}