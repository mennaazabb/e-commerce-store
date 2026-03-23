<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price' => $this->price,
            'compare_price' => $this->compare_price,
            'status' => $this->status,
            // يعطي true أو false لسهولة التعامل معها في الموبايل
            'is_available' => $this->quantity > 0,

            // إظهار نص الحالة
            'availability_status' => $this->quantity > 0 ? 'in_stock' : 'out_of_stock',
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'store' => [
                'id' => $this->store->id,
                'name' => $this->store->name,
            ],
            'category' => $this->whenLoaded('category', function () {
                return $this->category->name;
            }),
        ];
    }
}
