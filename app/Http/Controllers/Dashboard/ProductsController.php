<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductsController extends Controller
{
    protected $imageService;

    // حقن خدمة رفع الصور في الكنترولر
    public function __construct(ImageUploadService $imageService)
    {
        $this->imageService = $imageService;
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Product::class);

        $products = Product::with(['category', 'store'])
            ->filter($request->query())
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.products.index', compact('products'));
    }

    public function create()
    {
        $this->authorize('create', Product::class);

        return view('dashboard.products.create', [
            'product' => new Product(),
            'categories' => Category::all(),
        ]);
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();

        // معالجة الصورة باستخدام السيرفيس
        if ($request->hasFile('image')) {
            $data['image'] = $this->imageService->uploadImage($request->file('image'), 'products');
        }

        $data['store_id'] = Auth::user()->store_id;

        // إنشاء المنتج (استبعاد التاجات من مصفوفة الـ Create)
        $product = Product::create(Arr::except($data, ['tags']));

        // ربط التاجات
        $this->syncTags($product, $request->post('tags'));

        return redirect()->route('dashboard.products.index')
            ->with('success', 'Product created successfully');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $this->authorize('update', $product);

        $categories = Category::all();
        $tags = implode(',', $product->tags()->pluck('name')->toArray());

        return view('dashboard.products.edit', compact('product', 'tags', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $this->authorize('update', $product);

        $data = $request->validated();

        // تحديث الصورة: حذف القديمة ورفع الجديدة باستخدام السيرفيس
        if ($request->hasFile('image')) {
            $this->imageService->deleteImage($product->image);
            $data['image'] = $this->imageService->uploadImage($request->file('image'), 'products');
        }

        // تحديث البيانات الأساسية
        $product->update(Arr::except($data, ['tags']));

        // مزامنة التاجات
        $this->syncTags($product, $request->post('tags'));

        return redirect()->route('dashboard.products.index')
            ->with('success', "Product ({$product->name}) updated successfully");
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $this->authorize('delete', $product);

        $product->delete();

        return redirect()->route('dashboard.products.index')
            ->with('info', "Product moved to trash");
    }

    /**
     * دالة مساعدة لمزامنة التاجات مع المنتج
     */
    protected function syncTags(Product $product, $tags_string)
    {
        if (!$tags_string) {
            $product->tags()->detach();
            return;
        }

        $tag_ids = [];
        $tags = explode(',', $tags_string);

        foreach ($tags as $t_name) {
            $t_name = trim($t_name);
            if (!$t_name) continue;

            $slug = Str::slug($t_name);
            $tag = Tag::firstOrCreate(['slug' => $slug], ['name' => $t_name]);
            $tag_ids[] = $tag->id;
        }

        $product->tags()->sync($tag_ids);
    }
}
