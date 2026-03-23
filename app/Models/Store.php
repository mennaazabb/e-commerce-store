<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Str;

class Store extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'logo_image',
        'cover_image',
        'status',
        'user_id',        // مهم جدًا لما نسجل البائع
    ];

    protected $guarded = []; // أو ممكن تسيبيه فاضي

    protected static function booted()
    {
        static::saving(function (Store $store) {
            $store->slug = Str::slug($store->name);
        });
    }

    // علاقات
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'store_id', 'id');
    }
}
