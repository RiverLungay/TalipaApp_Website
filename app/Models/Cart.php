<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
  protected $fillable = ['user_id', 'product_id', 'store_id', 'quantity', 'pick_up','prepared', 'cancel'];
  protected $casts = [
        'prepared' => 'boolean',
    ];

public function product()
{
    return $this->belongsTo(Product::class, 'product_id');
}
public function user() {
    return $this->belongsTo(User::class);
}
    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }
}
