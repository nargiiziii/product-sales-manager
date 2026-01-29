<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //eloquent orm
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
