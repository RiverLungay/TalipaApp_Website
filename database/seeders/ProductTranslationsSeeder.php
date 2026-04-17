<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductTranslation;

class ProductTranslationsSeeder extends Seeder
{
    public function run(): void
    {
        $translations = [
            ['group_id' => 1, 'name' => 'banana', 'language' => 'en'],
            ['group_id' => 1, 'name' => 'saging', 'language' => 'tl'],
            ['group_id' => 2, 'name' => 'apple', 'language' => 'en'],
            ['group_id' => 2, 'name' => 'mansanas', 'language' => 'tl'],
            ['group_id' => 3, 'name' => 'mango', 'language' => 'en'],
            ['group_id' => 3, 'name' => 'mangga', 'language' => 'tl'],
            ['group_id' => 4, 'name' => 'orange', 'language' => 'en'],
            ['group_id' => 4, 'name' => 'kahel', 'language' => 'tl'],
            ['group_id' => 5, 'name' => 'grape', 'language' => 'en'],
            ['group_id' => 5, 'name' => 'ubas', 'language' => 'tl'],
            ['group_id' => 6, 'name' => 'rice', 'language' => 'en'],
            ['group_id' => 6, 'name' => 'bigas', 'language' => 'tl'],
            ['group_id' => 7, 'name' => 'egg', 'language' => 'en'],
            ['group_id' => 7, 'name' => 'itlog', 'language' => 'tl'],
            ['group_id' => 8, 'name' => 'chicken', 'language' => 'en'],
            ['group_id' => 8, 'name' => 'manok', 'language' => 'tl'],
            ['group_id' => 9, 'name' => 'pork', 'language' => 'en'],
            ['group_id' => 9, 'name' => 'baboy', 'language' => 'tl'],
            ['group_id' => 10, 'name' => 'beef', 'language' => 'en'],
            ['group_id' => 10, 'name' => 'baka', 'language' => 'tl'],
            ['group_id' => 11, 'name' => 'fish', 'language' => 'en'],
            ['group_id' => 11, 'name' => 'isda', 'language' => 'tl'],
            ['group_id' => 12, 'name' => 'carrot', 'language' => 'en'],
            ['group_id' => 12, 'name' => 'karot', 'language' => 'tl'],
            ['group_id' => 13, 'name' => 'tomato', 'language' => 'en'],
            ['group_id' => 13, 'name' => 'kamatis', 'language' => 'tl'],
            ['group_id' => 14, 'name' => 'onion', 'language' => 'en'],
            ['group_id' => 14, 'name' => 'sibuyas', 'language' => 'tl'],
            ['group_id' => 15, 'name' => 'potato', 'language' => 'en'],
            ['group_id' => 15, 'name' => 'patatas', 'language' => 'tl'],
        ];

        foreach ($translations as $t) {
            ProductTranslation::create($t);
        }
    }
}
