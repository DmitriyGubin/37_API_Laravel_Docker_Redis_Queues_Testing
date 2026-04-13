<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\ProductsResource;
use App\Services\ProductsService;
use App\Http\Requests\ProductsIndexRequest;
use App\Support\ApiResponse;

class ProductsController extends Controller
{
    public function __construct(
        protected ProductsService $service
    ) {}

    public function index(ProductsIndexRequest $request)
    {
        $products = $this->service->getAll(
            $request->validated()
        );

        return ApiResponse::success(
            ProductsResource::collection($products)->items()
        );
    }
}
