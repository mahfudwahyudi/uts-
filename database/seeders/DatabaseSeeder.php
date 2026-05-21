<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Kategori::factory(5)->create()->each(function (Kategori $kategori) {
            Produk::factory(4)->for($kategori)->create()->each(function (Produk $produk) {
                Transaksi::factory(rand(3, 6))
                    ->for($produk)
                    ->state(fn (array $attributes) => [
                        'harga_satuan' => $produk->harga,
                        'total' => $attributes['jumlah'] * $produk->harga,
                    ])
                    ->create();
            });
        });
    }
}
