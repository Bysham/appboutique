<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    // fillable protection des colonnes
    protected $fillable = [
        'name','icon'

    ];

    // relation 1,N avec product
    public function products():HasMany{
        return $this->hasMany(Product::class);
    }
}
