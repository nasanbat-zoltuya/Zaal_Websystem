<?php
// database/seeders/AdminSeeder.php
// Ажиллуулах: php artisan db:seed --class=AdminSeeder

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Admin хэрэглэгч үүсгэх (байгаа бол шинэчлэх)
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin',
                'email'    => 'admin@example.com',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ]
        );

        echo "✅ Admin үүсгэгдлээ!\n";
        echo "   Email:    admin@example.com\n";
        echo "   Password: admin123\n";
    }
}