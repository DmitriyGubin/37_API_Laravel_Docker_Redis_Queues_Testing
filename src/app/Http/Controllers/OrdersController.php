<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\OrdersResource;
use App\Services\OrdersService;
use App\Http\Requests\OrdersIndexRequest;
use App\Http\Requests\OrdersStoreRequest;
use App\Http\Requests\OrdersShowRequest;
use App\Http\Requests\OrderChangeStatusRequest;
use App\Support\ApiResponse;

class OrdersController extends Controller
{
    public function __construct(
        protected OrdersService $service
    ) {}

    public function index(OrdersIndexRequest $request)
    {
        $orders = $this->service->getAll(
            $request->validated()
        );

        return ApiResponse::success(
            OrdersResource::collection($orders)
        );
    }

    public function store(OrdersStoreRequest $request)
    {
        $order = $this->service->store(
            $request->validated()
        );

        return ApiResponse::success(
            new OrdersResource($order),
            'Created',
            201
        );
    }

    public function show($id)
    {
        $order = $this->service->show($id);

        return ApiResponse::success(
            new OrdersResource($order)
        );
    }

    public function changeStatus(OrderChangeStatusRequest $request, $id)
    {
        $order = $this->service->changeStatus($request->validated(), $id);

        return ApiResponse::success(
            new OrdersResource($order)
        );
    }
}
