<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    public $timestamps = false; // عشان انا شيلته وميعملش ابديت عليه بقا
    protected $fillable = [
        'name',
        'slug'
    ];
    public function products()
    {
        return $this->belongsToMany(
            Product::class, //related model
            'product_tag', //pivot table name
            'tag_id', //fk in piv table for the current model
            'product_tag', //fk in piv table fot the related model
            'id', //pk current model
            'id', //pk related model
        );
    }
}
