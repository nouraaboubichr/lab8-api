<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $computer = Category::firstOrCreate(['name' => 'Informatique']);
        $accessories = Category::firstOrCreate(['name' => 'Accessoires']);
        foreach ([
            ['Ordinateur Lenovo', 8500, 10, $computer->id],
            ['Ordinateur HP', 7200, 8, $computer->id],
            ['Ordinateur Dell', 9500, 5, $computer->id],
            ['Ecran Samsung', 1800, 12, $accessories->id],
            ['Clavier USB', 150, 25, $accessories->id],
            ['Souris Logitech', 120, 30, $accessories->id],
            ['Casque Bluetooth', 450, 14, $accessories->id],
            ['Disque SSD', 650, 9, $computer->id],
            ['Chargeur USB-C', 200, 15, $accessories->id],
            ['Webcam HD', 350, 7, $accessories->id],
            ['Tablette Lenovo', 2500, 6, $computer->id],
            ['Hub USB', 180, 20, $accessories->id],
        ] as [$name, $price, $quantity, $category]) {
            Product::firstOrCreate(['name' => $name], [
                'price' => $price, 'quantity' => $quantity, 'category_id' => $category,
                'description' => 'Produit de demonstration',
            ]);
        }
    }
}
