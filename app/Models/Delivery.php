<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    protected $fillable = ['order_id', 'recipient_name', 'phone_number', 'address_line1', 'address_line2', 'city', 'postal_code'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
