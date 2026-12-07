<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = "order";
    protected $guarded = [];

    function product() {
        return $this->belongsTo('App\Product', 'product_id');
    }
    
    public function deliveryItems()
    {
        return $this->hasMany(DeliveryItems::class, 'order_id');
    }

    function user() {
        return $this->belongsTo('App\User', 'id_user');
    }

    function invoice() {
        return $this->belongsTo('App\Invoice', 'invoice_id');
    }

    /**
     * Mengembalikan harga satuan historis saat PO dibuat agar tidak terpengaruh perubahan harga master produk.
     */
    public function getEffectiveUnitPriceAttribute(): float
    {
        if (array_key_exists('price', $this->attributes) && $this->attributes['price'] !== null) {
            return (float) $this->attributes['price'];
        }

        $qty = (int) $this->quantity;
        if ($qty > 0 && isset($this->attributes['total_harga']) && is_numeric($this->attributes['total_harga']) && (float) $this->attributes['total_harga'] > 0) {
            return round((float) $this->attributes['total_harga'] / $qty, 2);
        }

        return (float) ($this->product->price ?? 0);
    }
}
