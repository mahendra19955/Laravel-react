<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->truncate();

        DB::table('products')->insert([
            [
                'img' => '/products/men-runner.jpg',
                'brand' => 'Adidas',
                'title' => 'Adidas Men Runner Pro',
                'rating' => 4.5,
                'reviews' => 124,
                'sellPrice' => 2499,
                'orders' => '860',
                'mrp' => '3499',
                'discount' => 29,
                'category' => 'men',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'img' => '/products/women-flex.jpg',
                'brand' => 'Puma',
                'title' => 'Puma Women Flex Walk',
                'rating' => 4.3,
                'reviews' => 98,
                'sellPrice' => 2199,
                'orders' => '710',
                'mrp' => '3199',
                'discount' => 31,
                'category' => 'women',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'img' => '/products/kids-bounce.jpg',
                'brand' => 'Skechers',
                'title' => 'Skechers Kids Bounce',
                'rating' => 4.6,
                'reviews' => 67,
                'sellPrice' => 1799,
                'orders' => '640',
                'mrp' => '2499',
                'discount' => 28,
                'category' => 'child',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'img' => '/products/men-trainer.jpg',
                'brand' => 'Reebok',
                'title' => 'Reebok Men Gym Trainer',
                'rating' => 4.1,
                'reviews' => 72,
                'sellPrice' => 1999,
                'orders' => '540',
                'mrp' => '2899',
                'discount' => 31,
                'category' => 'men',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'img' => '/products/women-comfort.jpg',
                'brand' => 'Nike',
                'title' => 'Nike Women Comfort Air',
                'rating' => 4.8,
                'reviews' => 156,
                'sellPrice' => 3299,
                'orders' => '940',
                'mrp' => '4599',
                'discount' => 28,
                'category' => 'women',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'img' => '/products/kids-school.jpg',
                'brand' => 'Campus',
                'title' => 'Campus Kids School Active',
                'rating' => 4.0,
                'reviews' => 53,
                'sellPrice' => 1499,
                'orders' => '390',
                'mrp' => '1999',
                'discount' => 25,
                'category' => 'child',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
