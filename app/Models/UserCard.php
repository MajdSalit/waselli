<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCard extends Model
{
    use HasFactory;

    use HasFactory; 
    protected $fillable=[ 
        'userId',
        'productId',
        'name', 
        'description',
        'price',
        'amount',
        'photo',
        'store_id',
        'voucher',
    ];

    public function Product(){
        return $this->belongsTo(Product::class);
    }

    public function User(){
        return $this->belongsTo(User::class);
    }

    

    
}
