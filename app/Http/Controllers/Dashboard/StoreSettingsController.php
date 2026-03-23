<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StoreSettingsController extends Controller
{
    protected $imageService;

    // حقن السيرفيس في الكنترولر (Dependency Injection)
    public function __construct(ImageUploadService $imageService)
    {
        $this->imageService = $imageService;
    }

    public function edit()
    {
        $store = Auth::user()->store;

        if (!$store) {
            return redirect()->back()->with('error', 'Store not found.');
        }

        return view('dashboard.stores.edit', compact('store'));
    }

    public function update(Request $request)
    {
        $store = Auth::user()->store;

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo_image' => 'nullable|image|max:2048',
            'cover_image' => 'nullable|image|max:3072',
        ]);

        $data = $request->except(['logo_image', 'cover_image']);



        // استخدام السيرفيس لرفع اللوجو وحذف القديم
        if ($request->hasFile('logo_image')) {
            $this->imageService->deleteImage($store->logo_image);
            $data['logo_image'] = $this->imageService->uploadImage($request->file('logo_image'), 'stores/logos');
        }

        // استخدام السيرفيس لرفع الغلاف وحذف القديم
        if ($request->hasFile('cover_image')) {
            $this->imageService->deleteImage($store->cover_image);
            $data['cover_image'] = $this->imageService->uploadImage($request->file('cover_image'), 'stores/covers');
        }

        $store->update($data);

        return redirect()->back()->with('success', 'Store settings updated successfully!');
    }
}
