<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'status' => $this->status,

            // آمن وسريع جدًا
            'parent' => $this->whenLoaded('parent', fn() => $this->parent->name ?? '-'),
            'children_count' => $this->whenCounted('children'),
            'products_count' => $this->whenCounted('products'),

            //'created_at' => $this->created_at->format('Y-m-d H:i'),
        ];
    }
}
