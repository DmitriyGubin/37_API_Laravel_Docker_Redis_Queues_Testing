<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\StatusTransition;
use App\Models\Order;

class OrderChangeStatusRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $to_id = $this->input('status_id');
            $orderId = $this->route('id');
            $order = Order::findOrFail($orderId);
            if (!$order) {
                return;
            }
            $from_id = $order->status_id;
            if (!StatusTransition::where('from_id', $from_id)
                ->where('to_id', $to_id)
                ->exists()) {
                $validator->errors()->add(
                    'status_id',
                    'Invalid transition'
                );
            }
        });
    }

    public function rules(): array
    {
        return [
            'status_id' => ['required', 'integer', Rule::exists('statuses', 'id')],
        ];
    }
}
