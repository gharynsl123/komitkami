<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerSpesialPrice extends Model
{
    use HasFactory;
    protected $table = 'customer_spesial_price';
    protected $guarded = [];

    // product
    public function product() {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    // customer
    public function customer() {
        return $this->belongsTo(User::class, 'customer_id', 'id');
    }
}
