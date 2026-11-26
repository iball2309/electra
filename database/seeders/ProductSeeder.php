<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil akun penjual
        $seller = User::where('role', 'penjual')->first();

        if (!$seller) {
            return;
        }

        $products = [
            [
                'category' => 'Smartphone',
                'name' => 'Samsung Galaxy S25 Ultra',
                'description' => 'Smartphone flagship dengan performa tinggi dan kamera berkualitas.',
                'price' => 18999000,
                'stock' => 10,
                'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800',
            ],
            [
                'category' => 'Smartphone',
                'name' => 'iPhone 16 Pro',
                'description' => 'Smartphone Apple dengan desain premium dan performa canggih.',
                'price' => 17999000,
                'stock' => 8,
                'image' => 'https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=800',
            ],
            [
                'category' => 'Laptop',
                'name' => 'ASUS Vivobook 15',
                'description' => 'Laptop untuk kebutuhan produktivitas dan aktivitas sehari-hari.',
                'price' => 8500000,
                'stock' => 12,
                'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800',
            ],
            [
                'category' => 'Laptop',
                'name' => 'Lenovo IdeaPad Slim 5',
                'description' => 'Laptop dengan desain minimalis untuk pekerjaan dan belajar.',
                'price' => 10500000,
                'stock' => 7,
                'image' => 'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=800',
            ],
            [
                'category' => 'Aksesoris',
                'name' => 'Logitech Wireless Mouse',
                'description' => 'Mouse wireless untuk menunjang produktivitas.',
                'price' => 250000,
                'stock' => 20,
                'image' => 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=800',
            ],
            [
                'category' => 'Audio',
                'name' => 'Sony WH-1000XM5',
                'description' => 'Headphone dengan fitur noise cancelling.',
                'price' => 4999000,
                'stock' => 5,
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800',
            ],
        ];

        foreach ($products as $item) {

            // Cari kategori
            $category = Category::where('name', $item['category'])->first();

            if (!$category) {
                continue;
            }

            // Simpan atau perbarui produk
            Product::updateOrCreate(
                ['name' => $item['name']],
                [
                    'user_id' => $seller->id,
                    'category_id' => $category->id,
                    'slug' => Str::slug($item['name']),
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'image' => $item['image'],
                ]
            );
        }
    }
}
