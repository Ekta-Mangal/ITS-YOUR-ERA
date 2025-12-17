<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // SuperAdmin user
        User::create([
            'name' => 'Ekta Mangal',
            'email' => 'ektamangal8076@gmail.com',
            'email_verified_at' => Carbon::now(),
            'password' => Hash::make('Admin@123'),
            'role' => 'admin',
            'phone' => '+91-8076371375',
            'address' => 'Delhi, India',
            'city' => 'Delhi',
            'state' => 'Delhi',
            'pincode' => '110001',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Admin user
        User::create([
            'name' => 'Kabir Nna',
            'email' => 'admin@example.com',
            'email_verified_at' => Carbon::now(),
            'password' => Hash::make('Admin@123'),
            'role' => 'admin',
            'phone' => '+91-9306769383',
            'address' => 'Rohtak, India',
            'city' => 'Rohtak',
            'state' => 'Haryana',
            'pincode' => '124001',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Customer user
        User::create([
            'name' => 'Customer',
            'email' => 'customer@example.com',
            'email_verified_at' => Carbon::now(),
            'password' => Hash::make('Customer@123'),
            'role' => 'customer',
            'phone' => '+91-1234567890',
            'address' => 'Gurugram, India',
            'city' => 'Gurugram',
            'state' => 'Haryana',
            'pincode' => '122001',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Seed cute demo catalog
        $this->call([
            ProductSeeder::class,
        ]);
    }
}
