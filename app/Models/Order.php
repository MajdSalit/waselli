<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [ 
    'diliveryId', 
    'userId', 
    'order_number', 
    'total_amount', 
    'location', 
    'payment_info', 
    'description', 
    'first_name', 
    'last_name', 
    'phone_number', 
    'order_identifier',
    'storeId',
    'order_status'
];

public function user() { 
return $this->belongsTo(User::class); }

public function orderItems() { 
return $this->hasMany(OrderItem::class); }


}
