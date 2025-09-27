<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $table = 'vouchers';

    protected $fillable = [
        'store_id',
        'code',
        'discount_amount',
        'expiration_date',
    ];

    /**
     * Get the store that owns the voucher.
     */
    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    
    /**
     * Check if the voucher is expired.
     *
     * @return bool
     */
    public function isExpired()
    {
        return $this->expiration_date < now();
    }
}
