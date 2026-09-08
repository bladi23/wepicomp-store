<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::query()->whereIn('sku', $this->legacyDemoSkus())->update(['activo' => false]);

        foreach ($this->catalog() as $slug => $definition) {
            $category = Category::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $definition['name'],
                    'description' => $definition['description'],
                    'active' => true,
                ],
            );

            foreach ($definition['products'] as $product) {
                $productData = $product;
                unset($productData['description']);
                $image = $this->productImages()[$product['sku']] ?? null;
                $productData['imagen_url'] = $image ? 'images/products/'.$image : null;

                Product::updateOrCreate(
                    ['sku' => $product['sku']],
                    array_merge([
                        'category_id' => $category->id,
                        'categoria' => $slug,
                        'descripcion' => $product['description'],
                        'brand' => $this->brandFor($product['nombre']),
                        'discount_percent' => 0,
                        'promotion_starts_at' => null,
                        'promotion_ends_at' => null,
                        'socket' => null,
                        'tipo_ram' => null,
                        'ram_slots' => null,
                        'ram_max_capacity_gb' => null,
                        'ram_module_capacity_gb' => null,
                        'formato' => null,
                        'potencia_w' => null,
                        'potencia_recomendada_w' => null,
                        'incluye_cooler' => false,
                        'cooler_incluido' => null,
                        'tipo_refrigeracion' => null,
                        'tamano_radiador_mm' => null,
                        'activo' => true,
                    ], $productData),
                );
            }
        }
    }

    /**
     * Curated from WEPI COMP's inventory dated 2026-09-02.
     *
     * @return array<string, array{name: string, description: string, products: array<int, array<string, mixed>>}>
     */
    private function catalog(): array
    {
        return [
            'procesador' => [
                'name' => 'Procesador', 'description' => 'Procesadores para equipos de escritorio.',
                'products' => [
                    ['sku' => 'AMD/5-5600GT', 'nombre' => 'AMD Ryzen 5 5600GT con gráficos integrados', 'description' => 'Procesador para socket AM4 con gráficos integrados. Incluye cooler AMD Wraith Stealth.', 'precio' => 234, 'stock' => 9, 'socket' => 'AM4', 'tipo_ram' => 'DDR4', 'nucleos' => 6, 'frecuencia_base_ghz' => 3.60, 'graficos_integrados' => true, 'incluye_cooler' => true, 'cooler_incluido' => 'AMD Wraith Stealth'],
                    ['sku' => 'AMD/5-8600G', 'nombre' => 'AMD Ryzen 5 8600G con gráficos integrados', 'description' => 'Procesador para socket AM5 con gráficos integrados. Incluye cooler AMD Wraith Stealth.', 'precio' => 258, 'stock' => 6, 'socket' => 'AM5', 'tipo_ram' => 'DDR5', 'nucleos' => 6, 'frecuencia_base_ghz' => 4.30, 'graficos_integrados' => true, 'incluye_cooler' => true, 'cooler_incluido' => 'AMD Wraith Stealth'],
                    ['sku' => 'AMD/9-7900X', 'nombre' => 'AMD Ryzen 9 7900X', 'description' => 'Procesador para socket AM5 con gráficos integrados. No incluye cooler.', 'precio' => 509, 'stock' => 3, 'socket' => 'AM5', 'tipo_ram' => 'DDR5', 'nucleos' => 12, 'frecuencia_base_ghz' => 4.70, 'graficos_integrados' => true],
                ],
            ],
            'placa-madre' => [
                'name' => 'Placa Madre', 'description' => 'Placas madre clasificadas por socket y tipo de memoria.',
                'products' => [
                    ['sku' => 'PRIME B550M-A AC', 'nombre' => 'ASUS Prime B550M-A AC WiFi', 'description' => 'WiFi 5, cuatro ranuras DDR4 y socket AMD AM4.', 'precio' => 147, 'stock' => 9, 'socket' => 'AM4', 'tipo_ram' => 'DDR4', 'ram_slots' => 4, 'ram_max_capacity_gb' => 128, 'formato' => 'Micro-ATX'],
                    ['sku' => 'PRO B550M-P WIFI6E', 'nombre' => 'MSI Pro B550M-P WiFi 6E', 'description' => 'WiFi 6E, cuatro ranuras DDR4 y socket AMD AM4.', 'precio' => 153, 'stock' => 5, 'socket' => 'AM4', 'tipo_ram' => 'DDR4', 'ram_slots' => 4, 'ram_max_capacity_gb' => 128, 'formato' => 'Micro-ATX'],
                    ['sku' => 'TUF GAMING A620M-PLUS WIFI', 'nombre' => 'ASUS TUF Gaming A620M-Plus WiFi', 'description' => 'WiFi 6, cuatro ranuras DDR5 y socket AMD AM5.', 'precio' => 175, 'stock' => 4, 'socket' => 'AM5', 'tipo_ram' => 'DDR5', 'ram_slots' => 4, 'ram_max_capacity_gb' => 128, 'formato' => 'Micro-ATX'],
                ],
            ],
            'memoria-ram' => [
                'name' => 'Memoria RAM', 'description' => 'Memoria DIMM para equipos de escritorio.',
                'products' => [
                    ['sku' => 'AD4U320016G22-SGN', 'nombre' => 'ADATA DDR4 16GB 3200MHz CL22', 'description' => 'Módulo DIMM DDR4 de 16GB para escritorio.', 'precio' => 188, 'stock' => 8, 'tipo_ram' => 'DDR4', 'ram_module_capacity_gb' => 16, 'frecuencia_mhz' => 3200],
                    ['sku' => 'KF432C16BB/8', 'nombre' => 'Kingston Fury Beast DDR4 8GB 3200MHz', 'description' => 'Módulo DIMM DDR4 de 8GB para escritorio.', 'precio' => 123, 'stock' => 3, 'tipo_ram' => 'DDR4', 'ram_module_capacity_gb' => 8, 'frecuencia_mhz' => 3200],
                    ['sku' => 'AX5U5600C4616G-SLABRBK', 'nombre' => 'ADATA XPG Lancer Blade RGB DDR5 16GB 5600MHz', 'description' => 'Módulo DIMM DDR5 de 16GB, CL46, color negro.', 'precio' => 334, 'stock' => 10, 'tipo_ram' => 'DDR5', 'ram_module_capacity_gb' => 16, 'frecuencia_mhz' => 5600],
                ],
            ],
            'almacenamiento' => [
                'name' => 'Almacenamiento', 'description' => 'Unidades SSD SATA y NVMe.',
                'products' => [
                    ['sku' => 'SNV3S/500G', 'nombre' => 'SSD Kingston NV3 500GB NVMe', 'description' => 'PCIe 4.0 NVMe M.2, lectura de hasta 5000 MB/s.', 'precio' => 158, 'stock' => 10, 'tipo_almacenamiento' => 'SSD', 'capacidad_gb' => 500, 'interfaz' => 'M.2 NVMe PCIe 4.0'],
                    ['sku' => 'SPATIUM S270/480GB', 'nombre' => 'SSD MSI Spatium S270 480GB SATA', 'description' => 'Unidad SSD SATA de 480GB.', 'precio' => 106, 'stock' => 10, 'tipo_almacenamiento' => 'SSD', 'capacidad_gb' => 480, 'interfaz' => 'SATA III'],
                    ['sku' => 'SNV3S/1000G', 'nombre' => 'SSD Kingston NV3 1TB NVMe', 'description' => 'PCIe 4.0 NVMe M.2, lectura de hasta 6000 MB/s.', 'precio' => 222, 'stock' => 4, 'tipo_almacenamiento' => 'SSD', 'capacidad_gb' => 1000, 'interfaz' => 'M.2 NVMe PCIe 4.0'],
                ],
            ],
            'tarjeta-grafica' => [
                'name' => 'Tarjeta Gráfica', 'description' => 'Tarjetas gráficas dedicadas para juegos y creación.',
                'products' => [
                    ['sku' => 'DUAL-RTX3050-O6G', 'nombre' => 'ASUS Dual GeForce RTX 3050 OC 6GB', 'description' => 'Dos ventiladores, memoria GDDR6 y PCIe 4.0.', 'precio' => 350, 'discount_percent' => 8, 'stock' => 4, 'potencia_recomendada_w' => 550, 'vram_gb' => 6],
                    ['sku' => 'GV-N5060WF2MAX OC-8GD', 'nombre' => 'Gigabyte GeForce RTX 5060 Windforce MAX OC 8GB', 'description' => 'Dos ventiladores, memoria GDDR7 y PCIe 5.0.', 'precio' => 580, 'stock' => 3, 'potencia_recomendada_w' => 650, 'vram_gb' => 8],
                    ['sku' => 'TUF-RTX5080-O16G-GAMING', 'nombre' => 'ASUS TUF Gaming GeForce RTX 5080 OC 16GB', 'description' => 'Tres ventiladores, memoria GDDR7 y PCIe 5.0.', 'precio' => 2427, 'stock' => 1, 'potencia_recomendada_w' => 850, 'vram_gb' => 16],
                ],
            ],
            'gabinete' => [
                'name' => 'Gabinete', 'description' => 'Gabinetes compatibles con distintos formatos de placa.',
                'products' => [
                    ['sku' => 'R-CG580-BKADA4-G-2', 'nombre' => 'DeepCool CG580 4F V2 ARGB', 'description' => 'Gabinete negro con vidrio templado y cuatro ventiladores ARGB.', 'precio' => 105, 'discount_percent' => 10, 'stock' => 4, 'formato' => 'ATX,Micro-ATX,ITX'],
                    ['sku' => 'AQUARONX-CURVEGIGA10-WH', 'nombre' => 'Armaggeddon Aquaron X-Curve Giga 10 ARGB', 'description' => 'Gabinete blanco con vidrio templado y diez ventiladores.', 'precio' => 117, 'stock' => 4, 'formato' => 'ATX,Micro-ATX,ITX'],
                ],
            ],
            'fuente-poder' => [
                'name' => 'Fuente de Poder', 'description' => 'Fuentes certificadas para distintas exigencias de potencia.',
                'products' => [
                    ['sku' => 'GP-P650G PG5', 'nombre' => 'Gigabyte P650G PG5 650W 80 Plus Gold', 'description' => 'Fuente de 650W con certificación 80 Plus Gold y conector PCIe 5.1.', 'precio' => 77, 'stock' => 6, 'potencia_w' => 650, 'certificacion_fuente' => '80 PLUS Gold', 'modularidad_fuente' => 'No modular'],
                    ['sku' => 'GP-UD850GM PG5 ICE', 'nombre' => 'Gigabyte UD850GM PG5 ICE 850W 80 Plus Gold', 'description' => 'Fuente modular blanca de 850W con conector PCIe 5.1.', 'precio' => 129, 'stock' => 3, 'potencia_w' => 850, 'certificacion_fuente' => '80 PLUS Gold', 'modularidad_fuente' => 'Modular'],
                ],
            ],
            'refrigeracion' => [
                'name' => 'Refrigeración', 'description' => 'Soluciones de refrigeración para procesadores.',
                'products' => [
                    ['sku' => 'R-LE720-BKAMMN-G-1', 'nombre' => 'DeepCool LE720 360mm ARGB', 'description' => 'Refrigeración líquida negra compatible con AMD AM4 y AM5.', 'precio' => 88, 'stock' => 6, 'socket' => 'AM4,AM5', 'tipo_refrigeracion' => 'liquida', 'tamano_radiador_mm' => 360],
                    ['sku' => 'SKELETON 360 ARGB', 'nombre' => 'Antec Skeleton 360 ARGB', 'description' => 'Refrigeración líquida negra compatible con AMD AM4 y AM5.', 'precio' => 100, 'stock' => 4, 'socket' => 'AM4,AM5', 'tipo_refrigeracion' => 'liquida', 'tamano_radiador_mm' => 360],
                ],
            ],
            'monitor' => [
                'name' => 'Monitor', 'description' => 'Monitores para oficina y gaming.',
                'products' => [
                    ['sku' => 'INF20VBK', 'nombre' => 'Monitor Infinytek INF20VBK 19.5 pulgadas', 'description' => 'Panel LED TN Full HD, 75Hz, HDMI y VGA.', 'precio' => 105, 'stock' => 7, 'pantalla_pulgadas' => 19.5, 'resolucion' => '1920 × 1080 (Full HD)', 'frecuencia_monitor_hz' => 75],
                    ['sku' => '20VM0-GS27FABT-2SAR', 'nombre' => 'Monitor Gigabyte GS27FA 27 pulgadas 180Hz', 'description' => 'Panel IPS Full HD, 1ms, HDMI y DisplayPort.', 'precio' => 280, 'stock' => 2, 'pantalla_pulgadas' => 27, 'resolucion' => '1920 × 1080 (Full HD)', 'frecuencia_monitor_hz' => 180],
                ],
            ],
            'laptop' => [
                'name' => 'Laptops', 'description' => 'Equipos portátiles para estudio, trabajo y gaming.',
                'products' => [
                    ['sku' => 'IDEAPAD SLIM 3 15IAN8', 'nombre' => 'Lenovo IdeaPad Slim 3 Core i3-N305', 'description' => '8GB DDR5, SSD 512GB y pantalla Full HD de 15.6 pulgadas.', 'precio' => 556, 'stock' => 11],
                    ['sku' => 'HP 255R G10/ R7', 'nombre' => 'HP 255R G10 Ryzen 7 7735U', 'description' => '16GB DDR5, SSD 512GB y pantalla Full HD de 15.6 pulgadas.', 'precio' => 870, 'stock' => 4],
                    ['sku' => '15-fb3019la', 'nombre' => 'HP Victus Ryzen 7 con RTX 3050', 'description' => 'Ryzen 7 7445HS, 8GB DDR5, SSD 512GB y pantalla Full HD IPS de 144Hz.', 'precio' => 1070, 'stock' => 2],
                ],
            ],
            'teclado' => [
                'name' => 'Teclados', 'description' => 'Teclados para oficina y gaming.',
                'products' => [
                    ['sku' => 'K522WLR-RGB RED', 'nombre' => 'Teclado mecánico Redragon Kumara K522', 'description' => 'Formato compacto, color blanco y gris, iluminación RGB y switches rojos.', 'precio' => 59, 'stock' => 3],
                    ['sku' => 'LOGITECH/G413-TKL-SE', 'nombre' => 'Teclado mecánico Logitech G413 TKL SE', 'description' => 'Formato TKL, switches cafés e iluminación LED blanca.', 'precio' => 106, 'stock' => 2],
                ],
            ],
            'mouse' => [
                'name' => 'Mouse', 'description' => 'Mouse para uso diario y gaming.',
                'products' => [
                    ['sku' => '910-005790', 'nombre' => 'Mouse Logitech G203 negro', 'description' => 'Mouse gaming alámbrico Logitech G203.', 'precio' => 30, 'discount_percent' => 15, 'stock' => 5],
                    ['sku' => 'LOGITECH-G502-HERO', 'nombre' => 'Mouse Logitech G502 Hero negro', 'description' => 'Mouse gaming con sensor Hero y botones programables.', 'precio' => 70, 'stock' => 3],
                ],
            ],
            'audifonos' => [
                'name' => 'Audífonos', 'description' => 'Audífonos y headsets para juegos y comunicación.',
                'products' => [
                    ['sku' => 'RZ04-03240100-R3U1', 'nombre' => 'Audífonos Razer BlackShark V2 X', 'description' => 'Headset gaming negro con conexión jack de 3.5mm.', 'precio' => 82, 'stock' => 2],
                    ['sku' => 'LOGITECH/G733-BK', 'nombre' => 'Audífonos inalámbricos Logitech G733', 'description' => 'Headset gaming inalámbrico color negro.', 'precio' => 182, 'stock' => 3],
                ],
            ],
            'redes' => [
                'name' => 'Redes', 'description' => 'Routers y extensores para conectividad doméstica y empresarial.',
                'products' => [
                    ['sku' => 'CUDY/WR6500', 'nombre' => 'Router Cudy WR6500 WiFi 7', 'description' => 'Router BE6500 Gigabit de doble banda.', 'precio' => 106, 'stock' => 10],
                    ['sku' => 'TL-WA855RE', 'nombre' => 'Extensor WiFi TP-Link TL-WA855RE', 'description' => 'Extensor de cobertura inalámbrica TP-Link.', 'precio' => 22, 'stock' => 10],
                ],
            ],
            'impresora' => [
                'name' => 'Impresoras', 'description' => 'Impresoras para hogar, oficina y punto de venta.',
                'products' => [
                    ['sku' => 'C11CL62301', 'nombre' => 'Impresora Epson EcoTank L3350 WiFi', 'description' => 'Impresora multifunción con conectividad WiFi.', 'precio' => 292, 'stock' => 7],
                    ['sku' => 'CANON/G3180', 'nombre' => 'Impresora Canon Pixma G3180 dúplex', 'description' => 'Impresora multifunción con impresión dúplex.', 'precio' => 287, 'stock' => 1],
                ],
            ],
            'webcam' => [
                'name' => 'Cámaras web', 'description' => 'Cámaras para videollamadas y transmisión.',
                'products' => [
                    ['sku' => 'GENIUS-2000X2', 'nombre' => 'Cámara web Genius FaceCam 2000X2 Full HD', 'description' => 'Cámara web con resolución Full HD 1080p.', 'precio' => 30, 'stock' => 6],
                ],
            ],
            'energia' => [
                'name' => 'Energía y protección', 'description' => 'UPS y protección eléctrica para equipos tecnológicos.',
                'products' => [
                    ['sku' => 'POTENZZA/CITY-1500VA', 'nombre' => 'UPS Potenzza City 1500VA 900W', 'description' => 'Respaldo de energía de 1500VA y 900W.', 'precio' => 112, 'stock' => 4],
                ],
            ],
        ];
    }

    /** @return array<int, string> */
    private function legacyDemoSkus(): array
    {
        return [
            'WEP-00001', 'WEP-00002', 'WEP-00003', 'WEP-MB-002',
            'WEP-RAM-001', 'WEP-RAM-002', 'WEP-SSD-001', 'WEP-SSD-002',
            'WEP-GPU-001', 'WEP-GPU-002', 'WEP-CASE-001', 'WEP-CASE-002',
            'WEP-PSU-001', 'WEP-PSU-002', 'WEP-COOL-001', 'WEP-COOL-002',
            'WEP-MON-001',
        ];
    }

    private function brandFor(string $name): string
    {
        foreach (['ASUS', 'AMD', 'MSI', 'ADATA', 'Kingston', 'Gigabyte', 'DeepCool', 'Armaggeddon', 'Antec', 'Infinytek', 'Lenovo', 'HP', 'Redragon', 'Logitech', 'Razer', 'Cudy', 'TP-Link', 'Epson', 'Canon', 'Genius', 'Potenzza'] as $brand) {
            if (str_contains(strtolower($name), strtolower($brand))) {
                return $brand;
            }
        }

        return 'WepiComp';
    }

    /** @return array<string, string> */
    private function productImages(): array
    {
        return [
            'AMD/5-5600GT' => 'amd-ryzen-5-5600gt.png',
            'AMD/5-8600G' => 'amd-ryzen-5-8600g.png',
            'AMD/9-7900X' => 'amd-ryzen-9-7900x.png',
            'PRIME B550M-A AC' => 'asus-prime-b550m-a-ac-wifi.png',
            'PRO B550M-P WIFI6E' => 'msi-pro-b550m-p-wifi-6e.png',
            'TUF GAMING A620M-PLUS WIFI' => 'asus-tuf-gaming-a620m-plus-wifi.png',
            'AD4U320016G22-SGN' => 'adata-ddr4-16gb-3200.png',
            'KF432C16BB/8' => 'kingston-fury-beast-ddr4-8gb.png',
            'AX5U5600C4616G-SLABRBK' => 'adata-xpg-lancer-ddr5-16gb.png',
            'SNV3S/500G' => 'kingston-nv3-500gb.png',
            'SPATIUM S270/480GB' => 'msi-spatium-s270-480gb.png',
            'SNV3S/1000G' => 'kingston-nv3-1tb.png',
            'DUAL-RTX3050-O6G' => 'asus-rtx-3050-6gb.png',
            'GV-N5060WF2MAX OC-8GD' => 'gigabyte-rtx-5060-8gb.png',
            'TUF-RTX5080-O16G-GAMING' => 'asus-rtx-5080-16gb.png',
            'R-CG580-BKADA4-G-2' => 'deepcool-cg580-4f-v2.png',
            'AQUARONX-CURVEGIGA10-WH' => 'armaggeddon-aquaron-x-curve.png',
            'GP-P650G PG5' => 'gigabyte-p650g-pg5.png',
            'GP-UD850GM PG5 ICE' => 'gigabyte-ud850gm-pg5-ice.png',
            'R-LE720-BKAMMN-G-1' => 'deepcool-le720.png',
            'SKELETON 360 ARGB' => 'antec-skeleton-360.png',
            'INF20VBK' => 'infinytek-inf20vbk.png',
            '20VM0-GS27FABT-2SAR' => 'gigabyte-gs27fa.png',
            'IDEAPAD SLIM 3 15IAN8' => 'lenovo-ideapad-slim-3.png',
            'HP 255R G10/ R7' => 'hp-255r-g10.png',
            '15-fb3019la' => 'hp-victus-15-fb3019la.png',
            'K522WLR-RGB RED' => 'redragon-kumara-k522.png',
            'LOGITECH/G413-TKL-SE' => 'logitech-g413-tkl-se.png',
            '910-005790' => 'logitech-g203.png',
            'LOGITECH-G502-HERO' => 'logitech-g502-hero.png',
            'RZ04-03240100-R3U1' => 'razer-blackshark-v2-x.png',
            'LOGITECH/G733-BK' => 'logitech-g733.png',
            'CUDY/WR6500' => 'cudy-wr6500.png',
            'TL-WA855RE' => 'tp-link-tl-wa855re.png',
            'C11CL62301' => 'epson-ecotank-l3350.png',
            'CANON/G3180' => 'canon-pixma-g3180.png',
            'GENIUS-2000X2' => 'genius-facecam-2000x2.png',
            'POTENZZA/CITY-1500VA' => 'potenzza-city-1500va.png',
        ];
    }
}
