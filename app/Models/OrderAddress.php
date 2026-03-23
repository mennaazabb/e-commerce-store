<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderAddress extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'order_id',
        'type',
        'first_name',
        'last_name',
        'street_address',
        'city',
        'state',
        'country',
        'zip_code',
        'phone_number',
        'email',
    ];
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
