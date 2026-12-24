<?php

namespace Database\Seeders;

use App\Models\Inventory;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\Database\Seeder;

// Made-up demo data for trying the app. Do not run this on a real pharmacy's
// database, because the demo login is written in the README.
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command->error('Demo data is not for a live site. Use "php artisan staff:add" to add an account.');

            return;
        }

        User::firstOrCreate(['email' => 'staff@pharmacy.test'], ['name' => 'Nadeesha Perera', 'password' => 'demo-pharmacy']);

        // Name, category, batch, days until expiry, quantity, unit price
        foreach ([
            ['Paracetamol 500 mg', 'Pain relief', 'PC-1001', 420, 1200, 4.50],
            ['Paracetamol 500 mg', 'Pain relief', 'PC-0874', 12, 80, 4.50],
            ['Amoxicillin 250 mg', 'Antibiotic', 'AM-2040', 210, 340, 18.00],
            ['Cetirizine 10 mg', 'Allergy', 'CT-3312', -20, 45, 9.75],
            ['Metformin 500 mg', 'Diabetes', 'MF-4105', 300, 6, 12.25],
            ['Omeprazole 20 mg', 'Stomach', 'OM-5120', 28, 150, 22.00],
            ['Salbutamol inhaler', 'Asthma', 'SB-6003', 510, 8, 985.00],
        ] as [$name, $category, $batch, $days, $quantity, $price]) {
            Medicine::firstOrCreate(['medicine_name' => $name, 'batch_number' => $batch], [
                'category' => $category,
                'expiry_date' => today()->addDays($days),
                'quantity' => $quantity,
                'unit_price' => $price,
            ]);
        }

        // Name, code, supplier, stock, reorder level, purchase price
        foreach ([
            ['Surgical gloves, box of 100', 'GLV-100', 'Lanka Medical Supplies', 42, 20, 1850.00],
            ['Bandage roll 5 cm', 'BND-005', 'Kandy Health Traders', 15, 25, 120.00],
            ['Digital thermometer', 'THM-010', 'Lanka Medical Supplies', 10, 10, 1450.00],
            ['Face masks, box of 50', 'MSK-050', 'Kandy Health Traders', 96, 30, 650.00],
            ['Syringe 5 ml', 'SYR-005', 'Lanka Medical Supplies', 0, 200, 28.50],
        ] as [$name, $code, $supplier, $stock, $level, $price]) {
            Inventory::firstOrCreate(['item_code' => $code], [
                'item_name' => $name,
                'supplier_name' => $supplier,
                'stock_quantity' => $stock,
                'reorder_level' => $level,
                'purchase_price' => $price,
            ]);
        }
    }
}
