<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\PriceProduct;
use App\Models\Product;
use App\Models\UnitMeasurement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ProductSeeder extends Seeder
{
    /**
     * Seed products with inventory, prices and images.
     */
    public function run(): void
    {
        $products = [
            [
                'code' => 'HER-001',
                'name' => 'Martillo de Carpintero 16 oz',
                'description' => 'Martillo con mango de madera para trabajos de carpintería.',
                'measure' => '16 oz',
                'selling_price' => 35.90,
                'category' => 'Herramientas',
                'brand' => 'Truper',
                'unit' => 'und',
                'stock' => 24,
                'stock_min' => 5,
                'stock_max' => 60,
                'location' => 'Estante A1',
            ],
            [
                'code' => 'HER-002',
                'name' => 'Taladro Percutor 650W',
                'description' => 'Taladro percutor con potencia de 650W y mandril de 1/2".',
                'measure' => '650W',
                'selling_price' => 289.90,
                'category' => 'Herramientas',
                'brand' => 'Bosch',
                'unit' => 'und',
                'stock' => 12,
                'stock_min' => 3,
                'stock_max' => 30,
                'location' => 'Estante A2',
            ],
            [
                'code' => 'HER-003',
                'name' => 'Juego de Destornilladores 6 pzs',
                'description' => 'Set de destornilladores planos y Phillips con mango ergonómico.',
                'measure' => '6 pzs',
                'selling_price' => 49.90,
                'category' => 'Herramientas',
                'brand' => 'Stanley',
                'unit' => 'und',
                'stock' => 30,
                'stock_min' => 6,
                'stock_max' => 80,
                'location' => 'Estante A3',
            ],
            [
                'code' => 'HER-004',
                'name' => 'Cinta Métrica 5m',
                'description' => 'Cinta métrica retráctil de 5 metros con freno.',
                'measure' => '5m',
                'selling_price' => 22.50,
                'category' => 'Herramientas',
                'brand' => 'Stanley',
                'unit' => 'und',
                'stock' => 40,
                'stock_min' => 10,
                'stock_max' => 100,
                'location' => 'Estante A4',
            ],
            [
                'code' => 'MAT-001',
                'name' => 'Cemento Portland Tipo I 42.5 kg',
                'description' => 'Cemento Portland Tipo I en bolsa de 42.5 kg.',
                'measure' => '42.5 kg',
                'selling_price' => 32.50,
                'category' => 'Materiales de Construcción',
                'brand' => 'Cemento Sol',
                'unit' => 'bls',
                'stock' => 150,
                'stock_min' => 20,
                'stock_max' => 400,
                'location' => 'Almacén B1',
            ],
            [
                'code' => 'MAT-002',
                'name' => 'Yeso Cerámico 20 kg',
                'description' => 'Yeso cerámico de fraguado rápido en bolsa de 20 kg.',
                'measure' => '20 kg',
                'selling_price' => 18.90,
                'category' => 'Materiales de Construcción',
                'brand' => 'Sika',
                'unit' => 'bls',
                'stock' => 80,
                'stock_min' => 15,
                'stock_max' => 200,
                'location' => 'Almacén B2',
            ],
            [
                'code' => 'PLO-001',
                'name' => 'Tubo PVC 1/2" x 3m',
                'description' => 'Tubo de PVC de 1/2 pulgada y 3 metros de longitud.',
                'measure' => '1/2" x 3m',
                'selling_price' => 12.90,
                'category' => 'Plomería',
                'brand' => 'Pavco',
                'unit' => 'und',
                'stock' => 120,
                'stock_min' => 20,
                'stock_max' => 300,
                'location' => 'Estante C1',
            ],
            [
                'code' => 'PLO-002',
                'name' => 'Pegamento PVC 125 ml',
                'description' => 'Pegamento para tuberías de PVC en presentación de 125 ml.',
                'measure' => '125 ml',
                'selling_price' => 15.50,
                'category' => 'Plomería',
                'brand' => 'Pavco',
                'unit' => 'und',
                'stock' => 45,
                'stock_min' => 10,
                'stock_max' => 120,
                'location' => 'Estante C2',
            ],
            [
                'code' => 'ELE-001',
                'name' => 'Cable THW 12 AWG',
                'description' => 'Cable eléctrico THW calibre 12 AWG para instalaciones.',
                'measure' => '12 AWG',
                'selling_price' => 4.80,
                'category' => 'Electricidad',
                'brand' => 'Indeco',
                'unit' => 'm',
                'stock' => 500,
                'stock_min' => 100,
                'stock_max' => 1500,
                'location' => 'Estante D1',
            ],
            [
                'code' => 'PIN-001',
                'name' => 'Pintura Látex Blanco 1 galón',
                'description' => 'Pintura látex lavable color blanco en galón.',
                'measure' => '1 gal',
                'selling_price' => 58.90,
                'category' => 'Pinturas',
                'brand' => 'Anypsa',
                'unit' => 'gal',
                'stock' => 35,
                'stock_min' => 8,
                'stock_max' => 90,
                'location' => 'Estante E1',
            ],
            [
                'code' => 'SEG-001',
                'name' => 'Guantes de Seguridad',
                'description' => 'Guantes de seguridad con recubrimiento antideslizante.',
                'measure' => 'Talla M',
                'selling_price' => 9.90,
                'category' => 'Seguridad Industrial',
                'brand' => '3M',
                'unit' => 'und',
                'stock' => 100,
                'stock_min' => 20,
                'stock_max' => 250,
                'location' => 'Estante F1',
            ],
            [
                'code' => 'TOR-001',
                'name' => 'Tornillo Autorroscante 1"',
                'description' => 'Caja de tornillos autorroscantes de 1 pulgada.',
                'measure' => '1"',
                'selling_price' => 24.90,
                'category' => 'Tornillería',
                'brand' => 'Truper',
                'unit' => 'cja',
                'stock' => 60,
                'stock_min' => 10,
                'stock_max' => 150,
                'location' => 'Estante G1',
            ],
        ];

        $logo = public_path('assets/img/logo.png');

        foreach ($products as $data) {
            $category = Category::where('name', $data['category'])->firstOrFail();
            $brand = Brand::where('name', $data['brand'])->firstOrFail();
            $unit = UnitMeasurement::where('abbreviation', $data['unit'])->firstOrFail();

            $product = Product::updateOrCreate(
                ['code' => $data['code']],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'measure' => $data['measure'],
                    'selling_price' => $data['selling_price'],
                    'status' => Status::Active,
                    'category_id' => $category->id,
                    'brand_id' => $brand->id,
                    'unit_measurement_id' => $unit->id,
                ],
            );

            Inventory::updateOrCreate(
                ['product_id' => $product->id],
                [
                    'stock' => $data['stock'],
                    'stock_min' => $data['stock_min'],
                    'stock_max' => $data['stock_max'],
                    'location' => $data['location'],
                ],
            );

            PriceProduct::updateOrCreate(
                ['product_id' => $product->id, 'label' => 'Mayorista'],
                [
                    'quantity_min' => 6,
                    'price' => round($data['selling_price'] * 0.90, 2),
                ],
            );

            PriceProduct::updateOrCreate(
                ['product_id' => $product->id, 'label' => 'Docena'],
                [
                    'quantity_min' => 12,
                    'price' => round($data['selling_price'] * 0.85, 2),
                ],
            );

            $imagePath = "assets/img/products/{$product->code}.png";

            $product->images()->updateOrCreate(['path' => $imagePath]);

            $destination = public_path($imagePath);

            if (File::exists($logo) && ! File::exists($destination)) {
                File::ensureDirectoryExists(dirname($destination));
                File::copy($logo, $destination);
            }
        }
    }
}
