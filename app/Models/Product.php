<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'photo',
        'amount',
        'storeId',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class, 'storeId');
    }

    public function userCard()
    {
        return $this->hasMany(UserCard::class);
    }

    public function orderItem()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function product_translations()
    {
        return $this->hasMany(ProductTranslation::class,'product_id');
    }

    public function getTranslatedNameAttribute()
    {
        $locale = app()->getLocale();
        return $this->translations()->where('locale', $locale)->first()->name ?? $this->name;
    }

    public function getTranslatedDescriptionAttribute()
    {
        $locale = app()->getLocale();
        return $this->translations()->where('locale', $locale)->first()->description ?? $this->description;
    }
}
