<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'price',
        'quantity',
        'is_active'
    ];

    //eloquent orm
    public function sales()
    {
        return $this->hasMany(Sale::class());
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
