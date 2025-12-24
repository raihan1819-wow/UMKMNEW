<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Umkm;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductPhoto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Categories
        $categories = [
            ['nama_kategori' => 'Makanan', 'slug' => 'makanan', 'deskripsi' => 'Produk makanan olahan'],
            ['nama_kategori' => 'Minuman', 'slug' => 'minuman', 'deskripsi' => 'Produk minuman'],
            ['nama_kategori' => 'Kerajinan', 'slug' => 'kerajinan', 'deskripsi' => 'Produk kerajinan tangan'],
            ['nama_kategori' => 'Fashion', 'slug' => 'fashion', 'deskripsi' => 'Produk pakaian dan aksesoris'],
            ['nama_kategori' => 'Pertanian', 'slug' => 'pertanian', 'deskripsi' => 'Produk hasil pertanian'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Sample UMKM Owner
        $owner = User::create([
            'name' => 'Budi Santoso',
            'email' => 'owner@example.com',
            'password' => Hash::make('password'),
            'role' => 'umkm_owner',
        ]);

        $umkm = Umkm::create([
            'user_id' => $owner->id,
            'nama_usaha' => 'Warung Makan Sederhana',
            'alamat' => 'Jl. Pahlawan No. 123, Surabaya',
            'telepon' => '08123456789',
            'email' => 'warung@example.com',
            'deskripsi' => 'Warung makan dengan menu tradisional Indonesia yang lezat dan harga terjangkau.',
            'is_active' => true,
        ]);

        // Create Sample Products
        $products = [
            [
                'nama_produk' => 'Nasi Goreng Spesial',
                'deskripsi' => 'Nasi goreng dengan telur, ayam, dan sayuran segar.',
                'harga' => 25000,
                'stok' => 100,
                'categories' => [1], // Makanan
            ],
            [
                'nama_produk' => 'Es Jeruk Segar',
                'deskripsi' => 'Es jeruk peras dengan buah jeruk segar.',
                'harga' => 8000,
                'stok' => 50,
                'categories' => [2], // Minuman
            ],
            [
                'nama_produk' => 'Mie Goreng Jawa',
                'deskripsi' => 'Mie goreng dengan bumbu khas Jawa.',
                'harga' => 20000,
                'stok' => 80,
                'categories' => [1], // Makanan
            ],
        ];

        foreach ($products as $productData) {
            $categoryIds = $productData['categories'];
            unset($productData['categories']);
            
            $product = Product::create(array_merge($productData, [
                'umkm_id' => $umkm->id,
                'is_active' => true,
            ]));
            
            $product->categories()->attach($categoryIds);
        }

        // Create another UMKM Owner
        $owner2 = User::create([
            'name' => 'Siti Rahayu',
            'email' => 'siti@example.com',
            'password' => Hash::make('password'),
            'role' => 'umkm_owner',
        ]);

        $umkm2 = Umkm::create([
            'user_id' => $owner2->id,
            'nama_usaha' => 'Batik Cantik',
            'alamat' => 'Jl. Sudirman No. 45, Yogyakarta',
            'telepon' => '08567891234',
            'email' => 'batik@example.com',
            'deskripsi' => 'Menyediakan berbagai macam batik tulis dan cap asli Yogyakarta.',
            'is_active' => true,
        ]);

        Product::create([
            'umkm_id' => $umkm2->id,
            'nama_produk' => 'Batik Tulis Parang',
            'deskripsi' => 'Batik tulis motif parang dengan pewarnaan alami.',
            'harga' => 350000,
            'stok' => 20,
            'is_active' => true,
        ])->categories()->attach([3, 4]); // Kerajinan, Fashion

        Product::create([
            'umkm_id' => $umkm2->id,
            'nama_produk' => 'Kain Batik Cap',
            'deskripsi' => 'Kain batik cap motif kawung.',
            'harga' => 150000,
            'stok' => 50,
            'is_active' => true,
        ])->categories()->attach([3, 4]);
    }
}
