<?php

namespace App\Models;

use App\Observers\CartObserver;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Cart extends Model
{
    use HasFactory;
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'cookie_id',
        'user_id',
        'product_id',
        'quantity',
        'options'
    ];

    //EVENTS
    //creating,created,updating,updated,'saving,saved
    //deleting,deleted,restoring,restored,retrieved

    public static function booted()
    {
        static::observe(CartObserver::class);

        static::creating(function (Cart $cart) {
            $cart->id = Str::uuid();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withDefault([
            'name' => 'Anonymous'
        ]);
    }

    public function product()
    {
        return $this->belongsTo(Product::class)->withDefault(
            [
                'name' => 'unavailable product',
                'price' => 0
            ]
        );

    }

    public function getTotalAttribute()
    {
        return $this->quantity * ($this->product->price ?? 0);
    }
}
