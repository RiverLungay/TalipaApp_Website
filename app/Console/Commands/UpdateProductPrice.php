<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use Carbon\Carbon;

class UpdateProductPrice extends Command
{
    // Signature to call the command
    protected $signature = 'products:update-prices';
    protected $description = 'Update product price based on scheduled change';

    public function handle()
    {
       $today = Carbon::today(); 

$products = Product::whereNotNull('date_change_price')
    ->whereDate('date_change_price', '<=', $today)
    ->get();


        foreach ($products as $product) {
            $product->product_price = $product->price_change;
            $product->price_change = null; // optional
            $product->date_change_price = null; // optional
            $product->save();
        }

        $this->info('Product prices updated for ' . $products->count() . ' products.');
    }
}
