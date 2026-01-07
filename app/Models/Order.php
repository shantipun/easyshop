<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

protected $fillable = [
    'user_id',
    'first_name',
    'last_name',
    'email',
    'phone',
     'address',  
    'city',
    'country',
    'state',       // <-- add this
    'subtotal',
    'discount',
    'total_amount',
    'status',
    'payment_status',
    'payment_method',
    'shipping_address',
];


    // Relationship: Order has many OrderItems
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Relationship: Order belongs to User
   public function user()
{
    return $this->belongsTo(User::class); // links to orders.user_id
}

public function orderItems()
{
    return $this->hasMany(OrderItem::class); // links to order_items.order_id
}
}
