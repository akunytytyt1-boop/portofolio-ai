<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Sandika Dwi Kurniawan',
            'email' => 'admin@portofolio.com',
            'password' => Hash::make('admin12345'), // Password yang dienkripsi
        ]);
    }
}