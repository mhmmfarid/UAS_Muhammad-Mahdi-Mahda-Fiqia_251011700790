<?php

namespace Database\Seeders;

use App\Models\Dessert;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            ['password' => Hash::make('admin123')]
        );

        $desserts = [
            [
                'id_dessert' => 'DS001',
                'gambar' => 'desserts/tiramisu.jpg',
                'nama_dessert' => 'Tiramisu Klasik Italia',
                'komposisi' => 'Biskuit ladyfinger, keju mascarpone, espresso arabika, kuning telur, gula halus, bubuk kakao murni',
                'harga' => 45000,
                'kategori' => 'Cake',
            ],
            [
                'id_dessert' => 'DS002',
                'gambar' => 'desserts/pudding-karamel.jpg',
                'nama_dessert' => 'Pudding Karamel Custard',
                'komposisi' => 'Susu segar, krim kental, telur omega, saus gula karamel, ekstrak vanila Madagaskar',
                'harga' => 28000,
                'kategori' => 'Pudding',
            ],
            [
                'id_dessert' => 'DS003',
                'gambar' => 'desserts/matcha-gelato.jpg',
                'nama_dessert' => 'Matcha Gelato Artisan',
                'komposisi' => 'Bubuk matcha Uji Jepang, susu segar, krim kental, gula tebu, sejumput garam laut, daun mint segar',
                'harga' => 35000,
                'kategori' => 'Es Krim',
            ],
            [
                'id_dessert' => 'DS004',
                'gambar' => 'desserts/mango-sago.jpg',
                'nama_dessert' => 'Mango Sago Creamy',
                'komposisi' => 'Mangga harum manis segar, mutiara sagu transparan, susu evaporasi, santan kental, jeli mangga',
                'harga' => 32000,
                'kategori' => 'Minuman Dessert',
            ],
            [
                'id_dessert' => 'DS005',
                'gambar' => 'desserts/klepon-pandan.jpg',
                'nama_dessert' => 'Klepon Pandan Gula Aren',
                'komposisi' => 'Tepung ketan putih, sari daun pandan suji alami, gula aren organik cair, kelapa parut kukus, sedikit garam',
                'harga' => 22000,
                'kategori' => 'Tradisional',
            ],
            [
                'id_dessert' => 'DS006',
                'gambar' => 'desserts/red-velvet.jpg',
                'nama_dessert' => 'Red Velvet Cheesecake',
                'komposisi' => 'Tepung terigu protein rendah, bubuk kakao, buttermilk, cream cheese frosting, mentega, gula halus, remah red velvet',
                'harga' => 48000,
                'kategori' => 'Cake',
            ],
        ];

        foreach ($desserts as $item) {
            Dessert::updateOrCreate(
                ['id_dessert' => $item['id_dessert']],
                $item
            );
        }
    }
}
