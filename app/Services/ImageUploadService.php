<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class ImageUploadService
{
    public function uploadImage($file, $folder = 'uploads')
    {
        //return Storage::disk('public')->putFile($folder,$file);
        return $file->store($folder, 'public');
    }

    public function deleteImage($path)
    {
        if ($path && Storage::disk('public')->exists($path))
            return Storage::disk('public')->delete($path);
    }
}
