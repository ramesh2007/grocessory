<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Almarai Fresh Milk Full Fat',
                'category' => 'Dairy',
                'price' => 12.00,
                'unit' => '2L',
                'image_url' => 'https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&q=80&w=300',
                'keywords' => 'milk, laban, dairy, fresh',
            ],
            [
                'name' => 'Almarai Laban Up',
                'category' => 'Dairy',
                'price' => 1.50,
                'unit' => '200ml',
                'image_url' => 'https://images.unsplash.com/photo-1628088062854-d1870b4553da?auto=format&fit=crop&q=80&w=300',
                'keywords' => 'laban, drink, yogurt',
            ],
            [
                'name' => 'Bazzar Sliced White Bread',
                'category' => 'Bakery',
                'price' => 4.00,
                'unit' => 'packet',
                'image_url' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&q=80&w=300',
                'keywords' => 'bread, toast, white bread, khubz',
            ],
            [
                'name' => 'QFM Flour No. 1',
                'category' => 'Pantry',
                'price' => 5.00,
                'unit' => '1kg',
                'image_url' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&q=80&w=300',
                'keywords' => 'flour, baking, qfm',
            ],
            [
                'name' => 'Baladna Chicken Eggs',
                'category' => 'Dairy',
                'price' => 18.00,
                'unit' => '30 pcs',
                'image_url' => 'https://images.unsplash.com/photo-1582722872445-44dc5f7e3c8f?auto=format&fit=crop&q=80&w=300',
                'keywords' => 'eggs, white eggs, baladna',
            ],
            [
                'name' => 'Dandy Vanilla Ice Cream',
                'category' => 'Frozen',
                'price' => 10.00,
                'unit' => '1L',
                'image_url' => 'https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&q=80&w=300',
                'keywords' => 'ice cream, sweet, dessert',
            ],
            [
                'name' => 'Lays Chips Salt',
                'category' => 'Snacks',
                'price' => 6.00,
                'unit' => 'Family Pack',
                'image_url' => 'https://images.unsplash.com/photo-1566478919030-26d81dd812de?auto=format&fit=crop&q=80&w=300',
                'keywords' => 'chips, potato, lays, salt',
            ],
            [
                'name' => 'Pepsi',
                'category' => 'Beverages',
                'price' => 2.50,
                'unit' => '330ml',
                'image_url' => 'https://images.unsplash.com/photo-1622483767028-3f66f32aef97?auto=format&fit=crop&q=80&w=300',
                'keywords' => 'soda, drink, pepsi, cola',
            ],
            [
                'name' => 'Majboos Spice Mix',
                'category' => 'Pantry',
                'price' => 8.50,
                'unit' => '200g',
                'image_url' => 'https://images.unsplash.com/photo-1532336414038-cf19250c5757?auto=format&fit=crop&q=80&w=300',
                'keywords' => 'spices, majboos, cooking',
            ],
            [
                'name' => 'Basmati Rice India Gate',
                'category' => 'Pantry',
                'price' => 35.00,
                'unit' => '5kg',
                'image_url' => 'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&q=80&w=300',
                'keywords' => 'rice, basmati, grains',
            ],
        ];

        foreach ($products as $product) {
            DB::table('products')->insert($product);
        }
    }
}
