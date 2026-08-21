<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Customer;

use Illuminate\support\Facades\Hash;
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
        // Admin account - admins are created manually here, not through the registration form 
        // plan is either use mysql first 
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);


        // Sample staff account
        User::create([
            'name' => 'Staff User',
            'email' => 'staff@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Sample fishing materials
        $products = [
            ['name' => 'Carbon Fishing Rod 2.1m', 'category' => 'Rod & Reel', 'description' => 'Lightweight carbon fiber fishing rod.', 'price' => 1250.00, 'quantity' => 20, 'unit' => 'pcs'],
            ['name' => 'Spinning Reel 3000', 'category' => 'Rod & Reel', 'description' => 'Smooth drag spinning reel.', 'price' => 980.00, 'quantity' => 15, 'unit' => 'pcs'],
            ['name' => 'Monofilament Line 100m', 'category' => 'Fishing Line', 'description' => '20lb test monofilament line.', 'price' => 150.00, 'quantity' => 50, 'unit' => 'roll'],
            ['name' => 'Braided Line 150m', 'category' => 'Fishing Line', 'description' => '30lb braided fishing line.', 'price' => 280.00, 'quantity' => 40, 'unit' => 'roll'],
            ['name' => 'Circle Hooks Size 4', 'category' => 'Hooks', 'description' => 'Pack of 20 circle hooks.', 'price' => 60.00, 'quantity' => 100, 'unit' => 'pack'],
            ['name' => 'Soft Plastic Lure Set', 'category' => 'Lures & Baits', 'description' => 'Assorted soft plastic lures.', 'price' => 120.00, 'quantity' => 35, 'unit' => 'set'],
            ['name' => 'Cast Net 8ft', 'category' => 'Nets', 'description' => 'Heavy duty cast net.', 'price' => 850.00, 'quantity' => 8, 'unit' => 'pcs'],
            ['name' => 'Tackle Box Large', 'category' => 'Tackle Box', 'description' => 'Multi-compartment tackle box.', 'price' => 450.00, 'quantity' => 4, 'unit' => 'pcs'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Sample customers
        $customers = [
            ['name' => 'Juan Dela Cruz', 'email' => 'juan@example.com', 'phone' => '09171234567', 'address' => 'Dasmariñas, Cavite'],
            ['name' => 'Maria Santos', 'email' => 'maria@example.com', 'phone' => '09181234567', 'address' => 'Imus, Cavite'],
            ['name' => 'Pedro Reyes', 'email' => 'pedro@example.com', 'phone' => '09191234567', 'address' => 'Bacoor, Cavite'],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }

    }
}
