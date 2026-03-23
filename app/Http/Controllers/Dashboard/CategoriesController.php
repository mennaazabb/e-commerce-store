<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\ImageUploadService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\support\Str;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\CategoryRequest;

class CategoriesController extends Controller
{
    protected $imageService;

    // حقن الخدمة في الـ Constructor لتكون متاحة في كل الدوال
    public function __construct(ImageUploadService $imageService)
    {
        $this->imageService = $imageService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $request = request();
        //$query = Category::query();

        // if ($name = $request->query('name')) {
        //     $query->where('name', 'LIKE', "%{$name}%");
        // }
        // if ($status = $request->query('status')) {
        //     $query->where('status', '=', $status);
        // }


        $categories = Category::with('parent')
            // leftJoin('categories as parents', 'categories.parent_id', '=', 'parents.id')
            //     ->select([
            //         'categories.*',
            //         'parents.name as parent_name'
            //     ])
            //->select('categories.*')
            //->selectRaw('(select count(*) from products where category_id = categories.id) as products_count')
            ->withCount('products')
            ->filter($request->query())
            ->orderBy('categories.name')
            ->paginate(); //Query Builder object
        //$categories = Category::all(); //collection class
        return view('dashboard.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $parents = Category::all();
        $category = new Category();
        return view('dashboard.categories.create', compact('parents', 'category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {
        // 1. البيانات القادمة جاهزة ومفلترة
        $data = $request->validated();

        // 2. معالجة الصورة عبر الخدمة المختصة
        if ($request->hasFile('image')) {
            $data['image'] = $this->imageService->uploadImage($request->file('image'), 'categories');
        }

        //Request merge
        // $request->merge([
        //     'slug' => Str::slug($request->post('name'))
        // ]);
        //$data = $request->except('image');

        //Mass assignment نوع من انواع الحماية لاني ببعت كله مره واحده
        $category = Category::create($data);

        //PRG
        return redirect()->route('dashboard.categories.index')->with('success', 'Category created!');

        //return redirect(route('categories.index'));
        //return Redirect::route('categories.index');  //redirect takes route not view return view

    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        $products = $category->products()->with('store')->latest()->paginate(5);
        return view('dashboard.categories.show', compact('category', 'products'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //$category = Category::findOrFail($id);
        try {
            $category = Category::find($id);
        } catch (Exception $e) {
            return redirect()->route('dashboard.categories.index')->with('info', 'Record not found!');
        }

        //SELECT * FROM CATEGORY WHERE id <>$Id
        // AND (parent_id IS NULL OR parent_id <> $id)
        $parents = Category::where('id', '<>', $id)
            // منطق استثناء القسم نفسه وأبنائه من قائمة الأب المتاح (منع التداخل اللانهائي)
            ->where(function ($query) use ($id) {
                $query->whereNull('parent_id')
                    ->orWhere('parent_id', '<>', $id);
            })->get();
        // $parents = Category::where('id', '<>', $id)
        //     ->where(function ($query) use ($id) {
        //         $query->whereNull('parent_id')
        //             ->orWhere('parent_id', '<>', $id);
        //     })->dd();

        return view('dashboard.categories.edit', compact('category', 'parents'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, string $id)
    {
        //$request->validate(Category::rules($id));
        $category = Category::findOrFail($id);
        $old_image = $category->image;

        $data = $request->validated();

        //$data = $request->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $this->imageService->uploadImage($request->file('image'), 'categories');
        }

        $category->update($data);

        if ($request->hasFile('image') && $old_image) {
            $this->imageService->deleteImage($old_image);
        }

        // $category->fill(attributes: $request->all()); // on object level
        // $category->save();

        return redirect()->route('dashboard.categories.index')->with('success', 'Category updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        // حذف ناعم (Soft Delete)
        $category->delete();

        // if ($category->image) {
        //     Storage::disk('public')->delete($category->image);
        // }

        //Category::findOrFail($id)->delete();

        //Category::where('id', '=', $id)->delete();
        // Category::destroy($id);

        return redirect()->route('dashboard.categories.index')->with('success', 'Category deleted!');
    }

    public function trash()
    {
        $categories = Category::onlyTrashed()->paginate();
        return view('dashboard.categories.trash', compact('categories'));
    }

    public function restore(Category $category)
    {
        // $category = Category::onlyTrashed()->findOrFail($id);
        $category->restore();
        return redirect()->route('dashboard.categories.trash')->with('success', 'Category restored!');
    }

    public function forceDelete($id)
    {
        $category = Category::onlyTrashed()->findOrFail($id);
        $old_image = $category->image;
        $category->forceDelete();
        if ($old_image) {
            $this->imageService->deleteImage($category->image);
        }

        return redirect()->route('dashboard.categories.trash')->with('success', 'Category deleted forever!');
    }
}
