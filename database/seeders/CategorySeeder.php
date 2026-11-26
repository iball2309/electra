<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Smartphone',
                'description' => 'Berbagai jenis smartphone terbaru.'
            ],
            [
                'name' => 'Laptop',
                'description' => 'Laptop untuk kebutuhan kerja dan hiburan.'
            ],
            [
                'name' => 'Aksesoris',
                'description' => 'Aksesoris elektronik dan komputer.'
            ],
            [
                'name' => 'Audio',
                'description' => 'Perangkat audio dan perlengkapan suara.'
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
