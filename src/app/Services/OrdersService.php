<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Jobs\ExportOrderJob;

class OrdersService
{
    public function getAll(array $filters)
    {
        $query = Order::query();

        if (!empty($filters['status_id'])) {
            $query->where('status_id', $filters['status_id']);
        }

        if (!empty($filters['customer_id'])) {
            $query->where('customer_id', $filters['customer_id']);
        }

        if (!empty($filters['confirmed_at_from'])) {
            $query->where('confirmed_at', '>=', $filters['confirmed_at_from']);
        }

        if (!empty($filters['confirmed_at_to'])) {
            $query->where('confirmed_at', '<=', $filters['confirmed_at_to']);
        }

        return  $query->with(['Customer', 'Status', 'items.product'])->get();
    }

    public function store(array $request)
    {
        //Log::info($request);
        return DB::transaction(function () use ($request) {
            $productIds = collect($request['products'])->pluck('id');
            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $total = 0;
            $orderItems = [];
            foreach ($request['products'] as $item) {
                $product = $products[$item['id']];
                $updated = Product::where('id', $item['id'])
                    ->decrement('stock_quantity', $item['quantity']);
                $total += $product->price * $item['quantity'];
                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'total_price' => ($product->price) * $item['quantity']
                ];
            }
            $order = Order::create([
                'customer_id' => $request['customer_id'],
                'status_id' => 1,
                'total_amount' => $total
            ]);
            $order->items()->createMany($orderItems);
            return $order;
        });
    }

    public function show(int $id)
    {
        return Order::with(['Customer', 'Status', 'items.product'])->findOrFail($id);
    }

    public function changeStatus(array $request, int $id)
    {
        $order = Order::findOrFail($id);
        $result = $order->update([
            'status_id' => $request['status_id']
        ]);
        if($result && $request['status_id'] == 2) {
            ExportOrderJob::dispatch($id);
        }
        return $order;
    }
}
