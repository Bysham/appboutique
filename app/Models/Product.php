<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use function Symfony\Component\String\b;

class Product extends Model
{
    // fillable protection des colonnes
    protected $fillable = [
        'name','description','photo','miniature','price','discount','stock','category_id'

    ];

    // relation 1,1 avec category
    public function category():BelongsTo{
        return $this->belongsTo(Category::class);
    }
}
