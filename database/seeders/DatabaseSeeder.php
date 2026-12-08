<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Device;
use App\Models\Product;
use App\Models\RepairTicket;
use App\Models\Technician;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Louie Arapoc',
            'email' => 'admin@techfix.ph',
        ]);

        $tech1 = Technician::create([
            'name' => 'Eric Tejas Inoc',
            'specialization' => 'Laptop Hardware & Motherboard Repair',
            'phone' => '09171234501',
            'is_active' => true,
        ]);

        $tech2 = Technician::create([
            'name' => 'Clark Amores',
            'specialization' => 'OS Installation, Networking & Data Recovery',
            'phone' => '09171234502',
            'is_active' => true,
        ]);

        $tech3 = Technician::create([
            'name' => 'Rich Loue Arapoc',
            'specialization' => 'Custom Desktop Builds & GPU Diagnostics',
            'phone' => '09171234503',
            'is_active' => true,
        ]);

        $cust1 = Customer::create([
            'full_name' => 'Marco Antonio Reyes',
            'phone' => '09185550101',
            'email' => 'marco.reyes@gmail.com',
            'address' => 'Basak, Lapu-Lapu City, Cebu',
        ]);

        $cust2 = Customer::create([
            'full_name' => 'Clarissa Mae Lim',
            'phone' => '09185550102',
            'email' => 'clarissa.lim@gmail.com',
            'address' => 'Pajo, Lapu-Lapu City, Cebu',
        ]);

        $cust3 = Customer::create([
            'full_name' => 'Jomar Villanueva',
            'phone' => '09185550103',
            'email' => 'jomar.v@gmail.com',
            'address' => 'Mactan, Lapu-Lapu City, Cebu',
        ]);

        $cust4 = Customer::create([
            'full_name' => 'Angela Rose Mendoza',
            'phone' => '09185550104',
            'email' => 'angela.mendoza@gmail.com',
            'address' => 'Pusok, Lapu-Lapu City, Cebu',
        ]);

        $cust5 = Customer::create([
            'full_name' => 'Kenneth Bryan Tan',
            'phone' => '09185550105',
            'email' => 'kenneth.tan@gmail.com',
            'address' => 'Subabasbas, Lapu-Lapu City, Cebu',
        ]);

        $dev1 = Device::create([
            'customer_id' => $cust1->id,
            'device_type' => 'Laptop',
            'brand' => 'Lenovo',
            'model' => 'ThinkPad T480',
            'serial_number' => 'PF1A9B2C',
        ]);

        $dev2 = Device::create([
            'customer_id' => $cust1->id,
            'device_type' => 'Desktop',
            'brand' => 'Custom Build',
            'model' => 'Ryzen 5 5600 / RTX 3060',
            'serial_number' => 'CB2026-881',
        ]);

        $dev3 = Device::create([
            'customer_id' => $cust2->id,
            'device_type' => 'Laptop',
            'brand' => 'Asus',
            'model' => 'ROG Zephyrus G14',
            'serial_number' => 'M4NRKD019283',
        ]);

        $dev4 = Device::create([
            'customer_id' => $cust3->id,
            'device_type' => 'Laptop',
            'brand' => 'Acer',
            'model' => 'Nitro 5 AN515-58',
            'serial_number' => 'NHQFHSP0021',
        ]);

        $dev5 = Device::create([
            'customer_id' => $cust4->id,
            'device_type' => 'Laptop',
            'brand' => 'HP',
            'model' => 'Pavilion 15-eg2000',
            'serial_number' => '5CD2348K9L',
        ]);

        $dev6 = Device::create([
            'customer_id' => $cust5->id,
            'device_type' => 'Desktop',
            'brand' => 'Dell',
            'model' => 'OptiPlex 7090 Tower',
            'serial_number' => '9H8J7K6',
        ]);

        $tickets = [
            [
                'ticket_number' => 'TF-2026-001',
                'device_id' => $dev1->id,
                'technician_id' => $tech1->id,
                'issue_description' => 'Laptop not charging via USB-C port; intermittent power drop.',
                'diagnosis_notes' => 'Faulty USB-C charging controller IC; replaced port module.',
                'status' => 'Released',
                'estimated_cost' => 2500.00,
                'received_date' => '2026-11-25',
                'completed_date' => '2026-11-27',
            ],
            [
                'ticket_number' => 'TF-2026-002',
                'device_id' => $dev2->id,
                'technician_id' => $tech3->id,
                'issue_description' => 'No display output on monitor despite fans spinning.',
                'diagnosis_notes' => 'Reseated RAM modules and replaced oxidized PCIe riser cable.',
                'status' => 'Completed',
                'estimated_cost' => 1800.00,
                'received_date' => '2026-11-28',
                'completed_date' => '2026-11-30',
            ],
            [
                'ticket_number' => 'TF-2026-003',
                'device_id' => $dev3->id,
                'technician_id' => $tech1->id,
                'issue_description' => 'Thermal throttling and sudden shutdown during rendering.',
                'diagnosis_notes' => 'Cleaned clogged heatsink fins and reapplied liquid metal paste.',
                'status' => 'Released',
                'estimated_cost' => 1500.00,
                'received_date' => '2026-11-29',
                'completed_date' => '2026-12-01',
            ],
            [
                'ticket_number' => 'TF-2026-004',
                'device_id' => $dev4->id,
                'technician_id' => $tech2->id,
                'issue_description' => 'Blue Screen of Death (CRITICAL_PROCESS_DIED) on boot.',
                'diagnosis_notes' => 'Corrupted Windows 11 system files; performed clean OS install and backup.',
                'status' => 'Completed',
                'estimated_cost' => 1200.00,
                'received_date' => '2026-12-01',
                'completed_date' => '2026-12-02',
            ],
            [
                'ticket_number' => 'TF-2026-005',
                'device_id' => $dev5->id,
                'technician_id' => $tech1->id,
                'issue_description' => 'Cracked 15.6-inch FHD IPS LCD panel with vertical lines.',
                'diagnosis_notes' => 'Ordered replacement 30-pin eDP FHD IPS screen panel.',
                'status' => 'In Progress',
                'estimated_cost' => 4800.00,
                'received_date' => '2026-12-02',
                'completed_date' => null,
            ],
            [
                'ticket_number' => 'TF-2026-006',
                'device_id' => $dev6->id,
                'technician_id' => $tech2->id,
                'issue_description' => 'Slow boot times and clicking noise from secondary HDD.',
                'diagnosis_notes' => 'Failing 1TB HDD; cloned data to new 512GB NVMe SSD.',
                'status' => 'In Progress',
                'estimated_cost' => 3200.00,
                'received_date' => '2026-12-03',
                'completed_date' => null,
            ],
            [
                'ticket_number' => 'TF-2026-007',
                'device_id' => $dev1->id,
                'technician_id' => $tech2->id,
                'issue_description' => 'Keyboard keys W, A, S, D unresponsive after liquid spill.',
                'diagnosis_notes' => 'Cleaned motherboard trace corrosion; awaiting replacement backlit keyboard.',
                'status' => 'In Progress',
                'estimated_cost' => 2200.00,
                'received_date' => '2026-12-04',
                'completed_date' => null,
            ],
            [
                'ticket_number' => 'TF-2026-008',
                'device_id' => $dev3->id,
                'technician_id' => $tech3->id,
                'issue_description' => 'Battery swelling lifting the bottom chassis cover.',
                'diagnosis_notes' => 'Removed swollen Li-Po battery safely; installing OEM replacement.',
                'status' => 'Diagnosing',
                'estimated_cost' => 3600.00,
                'received_date' => '2026-12-05',
                'completed_date' => null,
            ],
            [
                'ticket_number' => 'TF-2026-009',
                'device_id' => $dev4->id,
                'technician_id' => $tech1->id,
                'issue_description' => 'Broken right display hinge separating from top lid bezel.',
                'diagnosis_notes' => 'Reinforced brass screw standoffs with epoxy and replaced hinge bracket.',
                'status' => 'Diagnosing',
                'estimated_cost' => 1650.00,
                'received_date' => '2026-12-06',
                'completed_date' => null,
            ],
            [
                'ticket_number' => 'TF-2026-010',
                'device_id' => $dev6->id,
                'technician_id' => $tech3->id,
                'issue_description' => 'RAM upgrade from 8GB to 32GB DDR4 and BIOS firmware update.',
                'diagnosis_notes' => 'Queued for dual-channel memory installation and stress test.',
                'status' => 'Pending',
                'estimated_cost' => 4100.00,
                'received_date' => '2026-12-07',
                'completed_date' => null,
            ],
        ];

        foreach ($tickets as $ticket) {
            RepairTicket::create($ticket);
        }

        $products = [
            [
                'name' => 'Smartphone OLED / LCD Screen Replacement',
                'category' => 'Cellphone Repair',
                'description' => 'OEM-grade display assembly swap with touch calibration and adhesive sealing.',
                'price' => 2800.00,
            ],
            [
                'name' => 'Cellphone Battery & Charging Port Service',
                'category' => 'Cellphone Repair',
                'description' => 'High-capacity replacement battery or Type-C / Lightning charging flex replacement.',
                'price' => 1250.00,
            ],
            [
                'name' => 'Full Hardware & Board Diagnostics',
                'category' => 'Diagnostics',
                'description' => 'Comprehensive thermal, battery health, storage SMART, and motherboard voltage testing.',
                'price' => 450.00,
            ],
            [
                'name' => 'Windows 10/11 OS Reformat & Driver Setup',
                'category' => 'Software & OS',
                'description' => 'Clean operating system installation, essential drivers, and malware cleanup.',
                'price' => 800.00,
            ],
            [
                'name' => '512GB NVMe M.2 SSD Upgrade Kit + Cloning',
                'category' => 'Upgrades',
                'description' => 'High-speed PCIe NVMe solid-state drive installation including full OS data migration.',
                'price' => 3200.00,
            ],
            [
                'name' => '16GB DDR4 Laptop / Desktop RAM Upgrade',
                'category' => 'Upgrades',
                'description' => 'Dual-channel memory module upgrade with stability and memtest verification.',
                'price' => 2400.00,
            ],
            [
                'name' => 'Deep Cooling Clean & Thermal Paste Repaste',
                'category' => 'Maintenance',
                'description' => 'Dust removal from fans/heatsinks and high-conductivity thermal compound application.',
                'price' => 950.00,
            ],
            [
                'name' => '65W GaN Fast Charger & Braided USB-C Cable',
                'category' => 'Accessories',
                'description' => 'Dual-port compact GaN power adapter compatible with smartphones and USB-C laptops.',
                'price' => 1150.00,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
