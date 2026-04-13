<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\StatusResource;
use App\Http\Resources\CustomerResource;
use App\Http\Resources\OrderItemResource;

class OrdersResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'customer_id' => $this->customer_id,
            'customer' => new CustomerResource(
                $this->whenLoaded('Customer')
            ),
            'status_id' => $this->status_id,
            'status' => new StatusResource(
                $this->whenLoaded('Status')
            ),
            'total_amount' => $this->total_amount,
            'confirmed_at' => $this->confirmed_at,
            'shipped_at' => $this->shipped_at,
            'items' => OrderItemResource::collection(
                $this->whenLoaded('items')
            )
        ];
    }
}
