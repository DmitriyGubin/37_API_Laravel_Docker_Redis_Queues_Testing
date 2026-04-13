<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Product;

class Category extends Model
{
    use HasFactory;
    public $timestamps = false;

    public function Products()
    {
        return $this->hasMany(Product::class);
    }
}
