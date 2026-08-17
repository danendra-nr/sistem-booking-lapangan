<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users (Admin & Regular User)
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ]
        );

        // Seed App Name Setting
        DB::table('settings')->updateOrInsert(
            ['key' => 'app_name'],
            [
                'value' => 'ArenaBooking',
                'created_at' => now(),
                'updated_at' => now()
            ]
        );

        // 2. Seed Fields
        DB::table('fields')->delete();
        DB::table('fields')->insert([
            [
                'name' => 'Lapangan Futsal A (Sintetis)',
                'type' => 'futsal',
                'price_per_hour' => 150000.00,
                'description' => 'Lapangan futsal rumput sintetis premium dengan penerangan LED terang.',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lapangan Futsal B (Vinyl)',
                'type' => 'futsal',
                'price_per_hour' => 175000.00,
                'description' => 'Lapangan futsal lantai vinyl standar internasional, nyaman untuk sendi.',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lapangan Badminton 1 (Premium Vinyl)',
                'type' => 'badminton',
                'price_per_hour' => 60000.00,
                'description' => 'Lapangan badminton dengan lantai karpet vinyl tebal dan tiang net kokoh.',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lapangan Badminton 2 (Premium Vinyl)',
                'type' => 'badminton',
                'price_per_hour' => 60000.00,
                'description' => 'Lapangan badminton dengan pencahayaan anti silau.',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lapangan Basket Indoor',
                'type' => 'basket',
                'price_per_hour' => 200000.00,
                'description' => 'Lapangan basket indoor lantai kayu jati (hardwood) dengan ring hydrolic.',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lapangan Tenis Outdoor',
                'type' => 'tenis',
                'price_per_hour' => 90000.00,
                'description' => 'Lapangan tenis outdoor hardcourt dengan pemandangan terbuka.',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 3. Seed Payment Settings
        DB::table('payment_settings')->delete();
        DB::table('payment_settings')->insert([
            [
                'provider_name' => 'Bank BCA',
                'account_number' => '8001928372',
                'account_name' => 'SISTEM BOOKING LAPANGAN CV',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'provider_name' => 'E-Wallet DANA',
                'account_number' => '081234567890',
                'account_name' => 'BOOKING LAPANGAN',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'provider_name' => 'QRIS (Gopay/OVO/ShopeePay)',
                'account_number' => 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=SISTEM_BOOKING_LAPANGAN_DUMMY',
                'account_name' => 'SISTEM BOOKING LAPANGAN',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
