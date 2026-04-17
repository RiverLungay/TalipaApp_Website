<?php



namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductTranslation;

class FillProductTranslationsSeeder extends Seeder
{
    public function run()
    {
        $products = Product::all();

        foreach ($products as $product) {
            // Skip if translation already exists
            $exists = ProductTranslation::where('product_id', $product->id)
                        ->where('language', 'en')
                        ->exists();

            if (!$exists) {
                ProductTranslation::create([
                    'product_id' => $product->id,
                    'language' => 'en',  // assuming current names are English
                    'product_name' => $product->product_name,
                ]);
            }
        }

        $this->command->info('All existing products added to product_translations as English.');
    }
}
