<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            ['name' => 'Reiseplanung', 'order' => 1],
            ['name' => 'Strände', 'order' => 2],
            ['name' => 'Kultur', 'order' => 3],
        ] as $category) {
            $category['slug'] = Str::slug($category['name']);
            BlogCategory::firstOrCreate(['name' => $category['name']], $category);
        }
    }
}
