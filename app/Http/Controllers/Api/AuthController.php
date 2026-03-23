<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\User;
use App\Repositories\Cart\CartRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function registerCustomer(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'phone_number' => 'nullable|string|unique:users,phone_number',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'role' => 'customer',
            'store_id' => null,
        ]);

        $token = $user->createToken('mobile')->plainTextToken;

        return response()->json([
            'message' => 'تم التسجيل كزبون بنجاح',
            'user' => $user,
            'token' => $token,
        ], 201);
    }

    // 2. تسجيل بائع + إنشاء متجر تلقائي
    public function registerVendor(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'phone_number' => 'nullable|string|unique:users,phone_number',
            'store_name' => 'required|string|max:255|unique:stores,name',
        ]);
        DB::beginTransaction();
        // إنشاء اليوزر كبائع
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'role' => 'vendor',
        ]);

        // إنشاء المتجر
        $store = Store::create([
            'name' => $request->store_name,
            'slug' => Str::slug($request->store_name),
            'user_id' => $user->id,
        ]);

        $user->store_id = $store->id;
        $user->save();

        $token = $user->createToken('mobile')->plainTextToken;
        DB::commit();

        // ربط المتجر بالبائع


        return response()->json([
            'message' => 'تم التسجيل كبائع وإنشاء متجرك بنجاح',
            'user' => $user,
            'store' => $store,
            'token' => $token,
        ], 201);
    }

    // 3. تسجيل دخول عادي (للجميع)
    public function login(Request $request, CartRepository $cartRepository)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['البيانات غير صحيحة'],
            ]);
        }

        // ----------------------------------------------------

        // أ. استخراج الـ ID المؤقت (الكوكي للويب والموبايل، أو Header مخصص للموبايل)
        $guestCartId = $request->cookie('cart_id') ?? $request->header('X-Cart-ID');

        if ($guestCartId) {
            // ب. تنفيذ عملية الدمج والتنظيف في قاعدة البيانات
            $cartRepository->mergeCartAfterLogin($guestCartId, $user->id);

            //$cartRepository->items = null;
            // ج. إعطاء أمر للعميل بمسح الكوكي القديم (لتجنب التضارب مستقبلاً)
            // هذا سيتم إرساله كـ Set-Cookie: cart_id=...; expires=... (ماضي) في الرد
            Cookie::queue(Cookie::forget('cart_id'));
        }

        $token = $user->createToken('mobile')->plainTextToken;

        return response()->json([
            'message' => 'تم تسجيل الدخول',
            'user' => $user,
            'token' => $token,
        ]);
    }

    // 4. تسجيل خروج
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'تم تسجيل الخروج']);
    }
}
