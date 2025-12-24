<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@umkm.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create UMKM Owner Users
        $owner1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@umkm.test',
            'password' => Hash::make('password'),
            'role' => 'umkm_owner',
        ]);

        $owner2 = User::create([
            'name' => 'Siti Rahayu',
            'email' => 'siti@umkm.test',
            'password' => Hash::make('password'),
            'role' => 'umkm_owner',
        ]);

        // Create Categories
        $categories = [
            ['name' => 'Makanan', 'slug' => 'makanan', 'icon' => 'restaurant-line', 'description' => 'Aneka makanan khas daerah'],
            ['name' => 'Minuman', 'slug' => 'minuman', 'icon' => 'cup-line', 'description' => 'Berbagai minuman segar dan tradisional'],
            ['name' => 'Kerajinan', 'slug' => 'kerajinan', 'icon' => 'scissors-cut-line', 'description' => 'Kerajinan tangan dan seni'],
            ['name' => 'Fashion', 'slug' => 'fashion', 'icon' => 'shirt-line', 'description' => 'Pakaian dan aksesoris'],
            ['name' => 'Pertanian', 'slug' => 'pertanian', 'icon' => 'plant-line', 'description' => 'Produk pertanian dan perkebunan'],
            ['name' => 'Kesehatan', 'slug' => 'kesehatan', 'icon' => 'heart-pulse-line', 'description' => 'Produk kesehatan dan herbal'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Create UMKM for Owner 1
        $umkm1 = Umkm::create([
            'user_id' => $owner1->id,
            'name' => 'Warung Sederhana Budi',
            'slug' => 'warung-sederhana-budi',
            'address' => 'Jl. Merdeka No. 123, Kelurahan Sukamaju, Kecamatan Cimanggis, Kota Depok',
            'phone' => '081234567890',
            'email' => 'warungbudi@example.com',
            'description' => 'Warung makan sederhana dengan menu masakan rumahan yang lezat dan harga terjangkau.',
            'is_active' => true,
        ]);

        // Create UMKM for Owner 2
        $umkm2 = Umkm::create([
            'user_id' => $owner2->id,
            'name' => 'Batik Siti Collection',
            'slug' => 'batik-siti-collection',
            'address' => 'Jl. Pahlawan No. 45, Kelurahan Cempaka, Kecamatan Sukmajaya, Kota Depok',
            'phone' => '087654321098',
            'email' => 'batiksiti@example.com',
            'description' => 'Koleksi batik tulis dan cap dengan motif tradisional Jawa yang elegan.',
            'is_active' => true,
        ]);

        // Create Products for UMKM 1
        $products1 = [
            ['name' => 'Nasi Goreng Spesial', 'price' => 25000, 'stock' => 50, 'description' => 'Nasi goreng dengan telur, ayam, dan sayuran segar'],
            ['name' => 'Mie Ayam Bakso', 'price' => 20000, 'stock' => 30, 'description' => 'Mie ayam dengan bakso sapi homemade'],
            ['name' => 'Es Teh Manis', 'price' => 5000, 'stock' => 100, 'description' => 'Es teh manis segar'],
            ['name' => 'Soto Ayam', 'price' => 22000, 'stock' => 40, 'description' => 'Soto ayam dengan kuah bening dan rempah tradisional'],
        ];

        foreach ($products1 as $prod) {
            $product = Product::create([
                'umkm_id' => $umkm1->id,
                'name' => $prod['name'],
                'slug' => Str::slug($prod['name']) . '-' . uniqid(),
                'description' => $prod['description'],
                'price' => $prod['price'],
                'stock' => $prod['stock'],
                'is_active' => true,
            ]);
            // Attach random categories
            $product->categories()->attach([1, 2]); // Makanan, Minuman
        }

        // Create Products for UMKM 2
        $products2 = [
            ['name' => 'Batik Tulis Mega Mendung', 'price' => 450000, 'stock' => 10, 'description' => 'Batik tulis motif mega mendung asli Cirebon'],
            ['name' => 'Batik Cap Kawung', 'price' => 150000, 'stock' => 25, 'description' => 'Batik cap motif kawung untuk sehari-hari'],
            ['name' => 'Kemeja Batik Pria', 'price' => 200000, 'stock' => 20, 'description' => 'Kemeja batik pria lengan panjang'],
            ['name' => 'Dress Batik Wanita', 'price' => 350000, 'stock' => 15, 'description' => 'Dress batik wanita elegan untuk acara formal'],
        ];

        foreach ($products2 as $prod) {
            $product = Product::create([
                'umkm_id' => $umkm2->id,
                'name' => $prod['name'],
                'slug' => Str::slug($prod['name']) . '-' . uniqid(),
                'description' => $prod['description'],
                'price' => $prod['price'],
                'stock' => $prod['stock'],
                'is_active' => true,
            ]);
            // Attach fashion category
            $product->categories()->attach([3, 4]); // Kerajinan, Fashion
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('');
        $this->command->info('Login Credentials:');
        $this->command->info('Admin: admin@umkm.test / password');
        $this->command->info('Owner 1: budi@umkm.test / password');
        $this->command->info('Owner 2: siti@umkm.test / password');
    }
}
