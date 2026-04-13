<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Product;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Status;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_creation()
    {
        $category = Category::factory()->create();
        $customer = Customer::factory()->create();
        $products = Product::factory()->createMany([
            [
                'price' => 200,
                'stock_quantity' => 100,
                'category_id' => $category->id
            ],
            [
                'price' => 300,
                'stock_quantity' => 200,
                'category_id' => $category->id
            ]
        ]);
        $status = Status::factory()->create([
            'name' => 'new'
        ]);
        $payload = [
            'customer_id' => $customer->id,
            'products' => [
                [
                    'id' => $products[0]->id,
                    'quantity' => 50,
                ],
                [
                    'id' => $products[1]->id,
                    'quantity' => 100,
                ]
            ]
        ];
        $response = $this->postJson('/api/v1/orders', $payload);
        $response->assertStatus(201);
        $this->assertDatabaseHas('orders', [
            'customer_id' => $customer->id,
            'status_id' => $status->id,
            'total_amount' => 40000 //200*50 + 300*100 = 40 000
        ]);

        $expectedStocks = [
            $products[0]->id => 50, // 100 - 50
            $products[1]->id => 100, // 200 - 100
        ];

        foreach ($expectedStocks as $id => $stock) {
            $this->assertDatabaseHas('products', [
                'id' => $id,
                'stock_quantity' => $stock
            ]);
        }
    }
}
