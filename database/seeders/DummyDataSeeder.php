<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Kategori Besar
        $football = Category::create([
            'name' => 'Football',
            'slug' => 'football',
            'is_active' => true
        ]);

        // 2. Buat Kategori Kecil (Anak dari Football)
        $shoes = Category::create([
            'parent_id' => $football->id,
            'name' => 'Football Shoes',
            'slug' => 'football-shoes',
            'is_active' => true
        ]);

        // 3. Buat Produk
        $product = Product::create([
            'name' => 'Nike Mercurial Vapor',
            'slug' => 'nike-mercurial-vapor',
            'description' => 'Sepatu bola performa tinggi.',
            'base_price' => 1500000,
            'is_active' => true
        ]);

        // Hubungkan Produk ke Kategori (Pivot table product_category)
        $product->categories()->attach($shoes->id);

        // 4. Buat Varian (Size)
        ProductVariant::create([
            'product_id' => $product->id,
            'size' => '40',
            'stock' => 10,
            'sku' => 'NMV-40',
            'weight' => 800 // Sesuai saran penambahan kolom berat tadi
        ]);

        ProductVariant::create([
            'product_id' => $product->id,
            'size' => '41',
            'stock' => 5,
            'sku' => 'NMV-41',
            'weight' => 850
        ]);

        $this->command->info('Data dummy Galaxy Sport berhasil dibuat!');
    }
}