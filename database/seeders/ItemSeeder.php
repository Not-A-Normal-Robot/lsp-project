<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::all()
            ->each(function ($category) {
                Item::factory()
                    ->count(4)
                    ->create(['category_id' => $category->id]);
            });
    }
}
