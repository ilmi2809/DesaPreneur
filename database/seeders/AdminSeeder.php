<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $adminEmail = 'admin@123.su';

        // Cek apakah admin dengan email tersebut sudah ada
        if (!User::where('email', $adminEmail)->exists()) {
            $password = Str::random(16);
            User::create([
                'name' => 'Admin',
                'email' => $adminEmail,
                'password' => bcrypt($password),
                'role' => 'admin',
            ]);
            $this->command?->warn("Admin: $adminEmail / $password");
        } else {
            echo "Admin with email $adminEmail already exists. Skipping...\n";
        }
    }
}
