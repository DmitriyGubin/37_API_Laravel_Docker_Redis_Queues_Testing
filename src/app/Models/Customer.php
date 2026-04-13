<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Order;

class Customer extends Model
{
    use HasFactory;
    public $timestamps = false;

    public function Orders()
    {
        return $this->hasMany(Order::class);
    }
}
