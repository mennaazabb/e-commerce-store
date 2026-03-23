<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;   // ده لازم يكون موجود
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'category_id',
        'quantity',
        'store_id',
        'price',
        'compare_price',
        'status'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id', 'id');
    }

    public function tags()
    {
        return $this->belongsToMany(
            Tag::class, //related model
            'product_tag', //pivot table name
            'product_id', //fk in piv table for the current model
            'tag_id', //fk in piv table fot the related model
            'id', //pk current model
            'id', //pk related model
        );
    }

    protected static function booted()
    {
        // 1. Global Scope: البائع يشوف منتجات متجره بس
        static::addGlobalScope('by_store', function (Builder $builder) {
            $user = Auth::user();
            if ($user && $user->role === 'vendor' && $user->store_id) {
                $builder->where('store_id', $user->store_id);
            }
        });

        // 2. Global Scope: الزائر والزبون يشوفوا active بس فقط
        static::addGlobalScope('published', function (Builder $builder) {
            $user = Auth::user();

            if (!$user || $user->isCustomer()) {
                $builder->where('status', 'active');
            }
            // البائع والأدمن يشوفوا كل حاجة
        });

        // slug تلقائي
        static::creating(function (Product $product) {
            $product->slug = Str::slug($product->name);
        });
    }

    public function scopeFilter(Builder $builder, $filters)
    {
        $user = Auth::user();

        // البائع والأدمن يقدروا يفلتروا بـ status لو عايزين
        if ($user && ($user->isVendor() || $user->isAdmin())) {
            $builder->when($filters['status'] ?? null, fn($q, $v) => $q->where('status', $v));
        }
        // الزائر والزبون ما يقدروش يفلتروا بـ status أبدًا (الـ Global Scope بيحميهم)

        $builder->when($filters['category_id'] ?? null, fn($q, $v) => $q->where('category_id', $v))
            ->when($filters['store_id'] ?? null, fn($q, $v) => $q->where('store_id', $v))
            ->when($filters['min_price'] ?? null, fn($q, $v) => $q->where('price', '>=', $v))
            ->when($filters['max_price'] ?? null, fn($q, $v) => $q->where('price', '<=', $v))
            ->when($filters['search'] ?? null, fn($q, $v) => $q->where('name', 'LIKE', "%{$v}%"));

        return $builder;
        // $builder->whereRaw(
        //     'Exists (select 1 from product_tag where tag_id = ? AND product_id= product.id)',
        //     [$value]
        // );
        // //$builder->whereRaw('id in (select product_id from product_tag where tag_id = ? )', [$value]);
        // // $builder->whereHas('tags', function ($builder) use ($value) {
        // //     $builder->where('id', '=', $value);
        // // });

    }
}
