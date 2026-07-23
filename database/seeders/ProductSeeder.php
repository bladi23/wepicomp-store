<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'nombre' => 'Procesador AMD Ryzen 7 7800X3D',
            'precio' => 450.00,
            'stock' => 10,
            'categoria' => 'procesador',
            'socket' => 'AM5',
            'tipo_ram' => 'DDR5',
            'imagen_url' => 'https://ejemplo.com/ryzen.jpg', // URL simulada por ahora
        ]);

        Product::create([
            'nombre' => 'Motherboard ASUS ROG Strix B650-A',
            'precio' => 280.00,
            'stock' => 5,
            'categoria' => 'placa_madre',
            'socket' => 'AM5',
            'tipo_ram' => 'DDR5',
            'imagen_url' => 'https://ejemplo.com/asus.jpg',
        ]);

        Product::create([
            'nombre' => 'Procesador Intel Core i5-13600K',
            'precio' => 320.00,
            'stock' => 8,
            'categoria' => 'procesador',
            'socket' => 'LGA1700',
            'tipo_ram' => 'DDR5',
            'imagen_url' => 'https://ejemplo.com/intel.jpg',
        ]);
    }
}
