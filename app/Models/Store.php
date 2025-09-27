<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'address',
        'contact',
        'photo',
        'category',
        'adminId',
        'userId',
    ];

    public function user() { 
        return $this->belongsTo(User::class, 'userId');
     }

    public function Product(){
        return $this->hasMany(Product::class,'storeId');
    }

    public function store_translations()
    {
        return $this->hasMany(StoreTranslation::class,'store_id');
    }

    public function voucher()
    {
        return $this->hasMany(Voucher::class);
    }
}
