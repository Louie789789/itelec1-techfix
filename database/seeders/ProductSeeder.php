<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Full Hardware Diagnostic',
                'category' => 'Diagnostics',
                'description' => 'Complete component-level testing for laptops, desktops, and mobile devices.',
                'price' => 500.00,
            ],
            [
                'name' => 'Screen Replacement Service',
                'category' => 'Repairs',
                'description' => 'OEM-grade LCD/OLED display replacement with 90-day warranty.',
                'price' => 3500.00,
            ],
            [
                'name' => 'NVMe SSD 1TB Upgrade Kit',
                'category' => 'Parts & Gear',
                'description' => 'High-speed PCIe Gen4 NVMe solid-state drive with thermal pad.',
                'price' => 4200.00,
            ],
            [
                'name' => 'Thermal Paste & Deep Cleaning',
                'category' => 'Repairs',
                'description' => 'Internal dust removal, fan servicing, and premium thermal compound application.',
                'price' => 850.00,
            ],
        ];

        foreach ($items as $item) {
            Product::create($item);
        }
    }
}