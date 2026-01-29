<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    //eloquent orm
    public function sales()
    {
        return $this->hasMany(Sale::class());
    }
}
