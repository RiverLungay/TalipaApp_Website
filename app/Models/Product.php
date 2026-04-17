<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
     protected $fillable = [
        'product_name',
        'product_category',
        'product_price',
        'product_unit',
        'product_qty',
        'product_freshness',
        'product_description',
        'harvest_date',
        'product_image',
        'deliver_availability',
        'pick_up_availability',
        'time_start',     
        'time_stop', 

        'seller_id', 
         'is_available', 
 'latitude',   // ✅ add this if missing
    'longitude',  // ✅ add this if missing

    ];
public function store()
{
    // products.seller_id → store.seller_id
    return $this->belongsTo(Store::class, 'seller_id', 'seller_id');
}
// Product.php
public function translations()
{
    return $this->hasMany(ProductTranslation::class, 'product_id', 'id');
}


// Optional: helper for searching across languages
public function translationNames()
{
    return $this->translations()->pluck('product_name')->toArray();
}

// Product.php

public function getCurrentPriceAttribute()
{
    // If there is a scheduled price and the date is reached, show price_change
    if ($this->price_change && $this->date_change_price) {
        $today = now()->toDateString();
        if ($today >= $this->date_change_price) {
            return $this->price_change;
        }
    }

    // Otherwise, return the normal price
    return $this->product_price;
}


}
