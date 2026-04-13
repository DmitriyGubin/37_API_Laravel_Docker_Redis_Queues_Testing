<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrdersIndexRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status_id' => ['integer', 'min:1', Rule::exists('statuses', 'id')],
            'customer_id' => ['integer', 'min:1', Rule::exists('customers', 'id')],
            'confirmed_at_from' => 'date',
            'confirmed_at_to' => 'date'
        ];
    }
}





