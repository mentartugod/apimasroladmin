<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UserApp;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        UserApp::firstOrCreate(
    ['email' => 'admin@agro.com'],
    [
        'name' => 'Admin',
        'password' => Hash::make('123456'),
        'birth_date' => '2000-01-01',
        'role' => 'admin'
    ]
);

}
}
