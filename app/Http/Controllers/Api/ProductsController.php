<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductCollection;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductsController extends Controller
{
    public function __construct()
    {
        // الكل يشوف، بس اللي يضيف/يعدل/يمسح لازم يكون مسجل دخول
        //$this->middleware('auth:sanctum')->except(['index', 'show']);
    }

    public function index(Request $request)
    {
        $products = Product::filter($request->query())->with('category', 'store')->paginate(15);
        //return ProductResource::collection($products);
        return ProductResource::collection($products);
    }

    public function store(StoreProductRequest $request)
    {
        // // الحماية: لازم يكون بائع
        // if (!Auth::user()?->isVendor()) {
        //     return response()->json(['message' => 'ممنوع – لازم تكون بائع'], 403);
        //}

        $this->authorize('create', Product::class);

        $data = $request->validated();

        // نضيف store_id تلقائيًا من اليوزر
        $data['store_id'] = Auth::user()->store_id;
        $data['image'] = $this->uploadImage($request);

        $product = Product::create($data);

        return new ProductResource($product->load('store', 'category'));
    }

    public function show(Product $product)
    {
        return new ProductResource($product->load('store', 'category'));
    }


    public function update(UpdateProductRequest $request, Product $product)
    {
        // الحماية: لازم يكون بائع + المنتج بتاعه
        // if (!Auth::user()?->isVendor() || $product->store_id !== Auth::user()->store_id) {
        //     return response()->json(['message' => 'ممنوع – المنتج مش بتاعك'], 403);
        // }
        $this->authorize('update', $product);

        $data = $request->validated();
        if ($request->hasFile('image')) {
            // حذف القديمة (اختياري لكن مهم)
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $this->uploadImage($request);
        }

        $product->update($data);

        return new ProductResource($product->load('store', 'category'));
    }

    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);
        // الحماية: لازم يكون بائع + المنتج بتاعه
        // if (!Auth::user()?->isVendor() || $product->store_id !== Auth::user()->store_id) {
        //     return response()->json(['message' => 'ممنوع – المنتج مش بتاعك'], 403);
        // }

        $product->delete();

        return response()->json(null, 204);
    }

    protected function uploadImage(Request $request)
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        return Storage::disk('public')->putFile('products', $request->file('image'));
        // هيرجع مثلاً: products/xY7z9kLmN.jpg
    }
}