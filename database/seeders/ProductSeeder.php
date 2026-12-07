<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Existing items
            ['name' => 'Full Hardware Diagnostic', 'category' => 'Diagnostics', 'description' => 'Complete component-level testing for laptops, desktops, and mobile devices.', 'price' => 500.00],
            ['name' => 'NVMe SSD 1TB Upgrade Kit', 'category' => 'Parts & Gear', 'description' => 'High-speed PCIe Gen4 NVMe solid-state drive with thermal pad.', 'price' => 4200.00],
            ['name' => 'Screen Replacement Service', 'category' => 'Repairs', 'description' => 'OEM-grade LCD/OLED display replacement with 90-day warranty.', 'price' => 3500.00],
            ['name' => 'Thermal Paste & Deep Cleaning', 'category' => 'Repairs', 'description' => 'Internal dust removal, fan servicing, and premium thermal compound application.', 'price' => 850.00],

            // Diagnostics
            ['name' => 'Motherboard Fault Diagnosis', 'category' => 'Diagnostics', 'description' => 'Board-level testing to find power, short-circuit and component failures.', 'price' => 800.00],
            ['name' => 'Battery and Charging Test', 'category' => 'Diagnostics', 'description' => 'Battery health check plus charger and charging port testing.', 'price' => 300.00],

            // Parts & Gear
            ['name' => '8GB DDR4 RAM Upgrade', 'category' => 'Parts & Gear', 'description' => '8GB DDR4 memory module, installed and tested for stability.', 'price' => 1500.00],
            ['name' => '500W Power Supply Unit', 'category' => 'Parts & Gear', 'description' => 'Reliable desktop power supply with installation and cable management.', 'price' => 2300.00],
            ['name' => 'Laptop Battery Replacement', 'category' => 'Parts & Gear', 'description' => 'Replacement laptop battery with a 6-month warranty.', 'price' => 2800.00],
            ['name' => 'Laptop Keyboard Replacement', 'category' => 'Parts & Gear', 'description' => 'Compatible replacement keyboard, fitted and tested key by key.', 'price' => 1800.00],

            // Repairs
            ['name' => 'Motherboard Repair', 'category' => 'Repairs', 'description' => 'Component-level repair for boards that will not power on or boot.', 'price' => 3000.00],
            ['name' => 'Charging Port Repair', 'category' => 'Repairs', 'description' => 'Soldering and replacement of loose or damaged laptop charging ports.', 'price' => 1200.00],

            // Software
            ['name' => 'OS Reformat and Driver Setup', 'category' => 'Software', 'description' => 'Fresh Windows installation with drivers and basic software installed.', 'price' => 700.00],
            ['name' => 'Virus and Malware Removal', 'category' => 'Software', 'description' => 'Full scan, threat removal and security hardening of your system.', 'price' => 600.00],
            ['name' => 'Data Backup and Recovery', 'category' => 'Software', 'description' => 'Backup of your files before repair, or recovery from a failing drive.', 'price' => 1500.00],
            ['name' => 'Software Installation Service', 'category' => 'Software', 'description' => 'Installation and setup of office, design and everyday software.', 'price' => 400.00],
        ];

        foreach ($items as $item) {
            Product::updateOrCreate(['name' => $item['name']], $item);
        }
    }
}