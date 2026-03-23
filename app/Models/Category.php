<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\support\Str;
use Illuminate\Validation\Rule;
use App\Rules\Filter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Category extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['name', 'parent_id', 'description', 'image', 'status', 'slug'];
    protected static function booted()
    {
        static::addGlobalScope('published', function (Builder $builder) {
            $user = Auth::user();
            if (!$user || $user->isCustomer()) {
                $builder->where('status', 'active');
            }
        });
        static::saving(function ($category) {
            $category->slug = Str::slug($category->name);
        });
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id', 'id')
            ->withDefault([
                'name' => '-'
            ]);
    }
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id', 'id');
    }
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }

    // public function scopeActive(Builder $builder)
    // {
    //     $builder->where('status', '=', 'active');
    // }
    public function scopeFilter(Builder $builder, $filters)
    {
        $user = Auth::user();
        if ($user && ($user->isVendor() || $user->isAdmin())) {
            $builder->when($filters['status'] ?? null, function ($builder, $value) {
                $builder->where('status', '=', $value);
            });
        }

        $builder->when($filters['name'] ?? null, function ($builder, $value) {
            $builder->where('name', 'LIKE', "%{$value}%");
        });



        // return $builder->when($filters['name'] ?? null, function ($q, $value) {
        //     $q->where('categories.name', 'LIKE', "%{$value}%");
        // })->when($filters['status'] ?? null, function ($q, $value) {
        //     $q->where('categories.status', '=', $value);
        // });

        // if ($filters['name'] ?? 'false') {
        //     $builder->where('name', 'LIKE', "%{$filters['name']}%");
        // }
        // if ($filters['status'] ?? 'false') {
        //     $builder->where('status', '=', $filters['status']);
        // }
        return $builder;
    }

    // public static function rules($id = 0)
    // {
    //     return [
    //         'name' => [
    //             'required',
    //             'string',
    //             'min:3',
    //             'max:255',
    //             Rule::unique('categories', 'name')->ignore($id),
    //             // function ($attribute, $value, $fails) {
    //             //     if (strtolower($value) == 'laravel') {
    //             //         $fails('this name is forbidden');
    //             //     }
    //             // }

    //             // new Filter(forbidden: 'laravel'),
    //             'filter:laravel'
    //         ],

    //         'parent_id' => ['nullable', 'int', 'exists:categories,id'],
    //         'image' => ['image', 'max:1048576', 'dimensions:min_widths=100,min_height=100'],
    //         'status' => ['in:active,archived']
    //     ];
    // }

    // أضيفي هذا الـ Accessor للحصول على رابط الصورة دائماً بشكل آمن
    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return asset('assets/img/default-category.png');
        }
        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }
        return asset('storage/' . $this->image);
    }



    //protected $guarded = ['id'];
}
