<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartHistory extends Model
{
    use HasFactory;

    protected $table = 'cart_history';

    protected $fillable = [
        'user_id',
        'product_id',
        'store_id',
        'quantity',
        'pick_up',
        'prepared',
        'cancel',
        'created_at',
        'updated_at',
    ];
}