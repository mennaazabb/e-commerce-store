<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Repositories\Cart\CartRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Str;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $cart;
    public function __construct(CartRepository $cart)
    {
        $this->cart = $cart;
        //$this->middleware('auth:sanctum')->except('index');
    }

    public function index()
    {
        return response()->json([
            'items' => $this->cart->get(),
            'total' => $this->cart->total(),
            'count' => $this->cart->get()->count(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'int', 'exists:products,id'],
            'quantity' => ['nullable', 'int', 'min:1']
        ]);

        $product = Product::findOrFail($request->product_id);
        $item = $this->cart->add($product, $request->quantity);

        $response = response()->json([
            'message' => 'تم الإضافة للسلة',
            'item' => $item,
            'cart' => $this->cart->get(),
            'total' => $this->cart->total(),
            'count' => $this->cart->get()->count()
        ]);

        if ($cookie = Cookie::getQueuedCookies()) {
            foreach ($cookie as $queued) {
                $response->headers->setCookie($queued);
            }
        }

        return $response;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1']
        ]);

        $this->cart->update($product, $request->quantity);
        return response()->json([
            'message' => 'تم التحديث',
            'cart' => $this->cart->get(),
            'total' => $this->cart->total(),
            'count' => $this->cart->get()->count(),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $this->cart->delete($product);

        return response()->json([
            'message' => 'تم الحذف',
            'cart' => $this->cart->get(),
            'total' => $this->cart->total(),
            'count' => $this->cart->get()->count(),
        ]);
    }

    public function empty()
    {
        $this->cart->empty();
        return response()->json([
            'message' => 'تم تفريغ السلة',
            'cart' => collect([]),
            'total' => 0,
            'count' => 0,
        ]);
    }

}
