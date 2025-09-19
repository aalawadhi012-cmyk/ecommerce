<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'product_id',
        'quantity',
    ];

    // ربط مع مودل العميل
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // ربط مع مودل المنتج
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
