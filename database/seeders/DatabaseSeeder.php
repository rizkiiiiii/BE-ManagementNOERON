<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat 1 Admin
        User::create([
            'name'     => 'Super Admin',
            'email'    => 'admin@noeron.com',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);

        // Buat 1 User Dummy
        User::create([
            'name'     => 'Karyawan Teladan',
            'email'    => 'user@noeron.com',
            'password' => Hash::make('password123'),
            'role'     => 'user',
        ]);
    }
}
