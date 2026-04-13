<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
//use Illuminate\Validation\Validator;
use App\Models\Product;

class OrdersStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $products = Product::whereIn('id', collect($this->products)->pluck('id'))
                ->get()
                ->keyBy('id');

            foreach ($this->products as $index => $item) {
                $product = $products[$item['id']] ?? null;
                if (!$product) continue;
                if ($product->stock_quantity < $item['quantity']) {
                    $validator->errors()->add(
                        "products.$index.quantity",
                        "There are not enough items of ID={$item['id']} in stock"
                    );
                }
            }
        });
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'integer', Rule::exists('customers', 'id')],
            'products' => ['required', 'array'],
            'products.*.id' => ['required', Rule::exists('products', 'id')],
            'products.*.quantity' => ['required', 'integer', 'min:1']
        ];
    }
}
