<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;
use App\Models\Status;
use App\Models\Order_item;

class Order extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'customer_id',
        'status_id',
        'total_amount',
        'confirmed_at',
        'shipped_at'
    ];

    public function Customer()
    {
        return $this->belongsTo(Customer::class,'customer_id');
    }

    public function Status()
    {
        return $this->belongsTo(Status::class,'status_id');
    }

    public function items()
    {
        return $this->hasMany(Order_item::class);
    }
}
