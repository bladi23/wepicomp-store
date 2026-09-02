<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            'procesador' => ['name' => 'Procesador', 'products' => [
                ['sku' => 'WEP-00001', 'nombre' => 'Procesador AMD Ryzen 7 7800X3D', 'precio' => 450, 'stock' => 10, 'socket' => 'AM5', 'tipo_ram' => 'DDR5'],
                ['sku' => 'WEP-00003', 'nombre' => 'Procesador Intel Core i5-13600K', 'precio' => 320, 'stock' => 8, 'socket' => 'LGA1700', 'tipo_ram' => 'DDR5'],
            ]],
            'placa-madre' => ['name' => 'Placa Madre', 'products' => [
                ['sku' => 'WEP-00002', 'nombre' => 'Motherboard ASUS ROG Strix B650-A', 'precio' => 280, 'stock' => 5, 'socket' => 'AM5', 'tipo_ram' => 'DDR5', 'formato' => 'ATX'],
                ['sku' => 'WEP-MB-002', 'nombre' => 'Motherboard MSI PRO B760-P', 'precio' => 210, 'stock' => 6, 'socket' => 'LGA1700', 'tipo_ram' => 'DDR5', 'formato' => 'ATX'],
            ]],
            'memoria-ram' => ['name' => 'Memoria RAM', 'products' => [
                ['sku' => 'WEP-RAM-001', 'nombre' => 'Memoria Kingston Fury Beast 16GB DDR5', 'precio' => 69, 'stock' => 12, 'tipo_ram' => 'DDR5'],
                ['sku' => 'WEP-RAM-002', 'nombre' => 'Memoria Corsair Vengeance 32GB DDR5', 'precio' => 125, 'stock' => 7, 'tipo_ram' => 'DDR5'],
            ]],
            'almacenamiento' => ['name' => 'Almacenamiento', 'products' => [
                ['sku' => 'WEP-SSD-001', 'nombre' => 'SSD Kingston NV2 1TB NVMe', 'precio' => 78, 'stock' => 15],
                ['sku' => 'WEP-SSD-002', 'nombre' => 'SSD Samsung 990 EVO 2TB NVMe', 'precio' => 185, 'stock' => 5],
            ]],
            'tarjeta-grafica' => ['name' => 'Tarjeta Gráfica', 'products' => [
                ['sku' => 'WEP-GPU-001', 'nombre' => 'Tarjeta gráfica NVIDIA RTX 4060 8GB', 'precio' => 420, 'stock' => 6, 'potencia_recomendada_w' => 550],
                ['sku' => 'WEP-GPU-002', 'nombre' => 'Tarjeta gráfica AMD RX 7700 XT 12GB', 'precio' => 590, 'stock' => 4, 'potencia_recomendada_w' => 700],
            ]],
            'gabinete' => ['name' => 'Gabinete', 'products' => [
                ['sku' => 'WEP-CASE-001', 'nombre' => 'Gabinete Corsair 4000D Airflow', 'precio' => 110, 'stock' => 8, 'formato' => 'ATX'],
                ['sku' => 'WEP-CASE-002', 'nombre' => 'Gabinete Cooler Master MasterBox ATX', 'precio' => 89, 'stock' => 9, 'formato' => 'ATX'],
            ]],
            'fuente-poder' => ['name' => 'Fuente de Poder', 'products' => [
                ['sku' => 'WEP-PSU-001', 'nombre' => 'Fuente EVGA 600W 80 Plus', 'precio' => 75, 'stock' => 10, 'potencia_w' => 600],
                ['sku' => 'WEP-PSU-002', 'nombre' => 'Fuente Corsair RM750e 750W Gold', 'precio' => 135, 'stock' => 7, 'potencia_w' => 750],
            ]],
            'refrigeracion' => ['name' => 'Refrigeración', 'products' => [
                ['sku' => 'WEP-COOL-001', 'nombre' => 'Cooler DeepCool AK400', 'precio' => 48, 'stock' => 11, 'socket' => 'AM5,LGA1700'],
                ['sku' => 'WEP-COOL-002', 'nombre' => 'Refrigeración líquida Cooler Master 240', 'precio' => 125, 'stock' => 5, 'socket' => 'AM5,LGA1700'],
            ]],
            'monitor' => ['name' => 'Monitor', 'products' => [
                ['sku' => 'WEP-MON-001', 'nombre' => 'Monitor LG UltraGear 24 pulgadas 144Hz', 'precio' => 210, 'stock' => 6],
            ]],
        ];

        foreach ($catalog as $slug => $definition) {
            $category = Category::updateOrCreate(['slug' => $slug], ['name' => $definition['name'], 'active' => true]);

            foreach ($definition['products'] as $data) {
                Product::updateOrCreate(
                    ['sku' => $data['sku']],
                    array_merge($data, ['category_id' => $category->id, 'categoria' => $slug, 'activo' => true]),
                );
            }
        }
    }
}
