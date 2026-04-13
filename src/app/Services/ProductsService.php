<?php

namespace App\Services;

use App\Models\Product;

class ProductsService
{
    protected $perPage = 3;

    public function getAll(array $filters)
    {
        $query = Product::query();

        if (!empty($filters['name'])) {
            $query->where('name', 'like', '%' . $filters['name'] . '%');
        }

        if (!empty($filters['sku'])) {
            $query->where('sku', 'like', '%' . $filters['sku'] . '%');
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }
        return  $query->with('Category')->paginate($this->perPage);
    }
}
