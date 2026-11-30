<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Owner Account
        User::updateOrCreate(
            ['email' => 'owner@minibook.test'],
            [
                'name' => 'Owner MiniBook',
                'password' => Hash::make('password'),
                'role' => 'owner',
                'phone' => '081234567890',
            ]
        );

        // Admin Account
        User::updateOrCreate(
            ['email' => 'admin@minibook.test'],
            [
                'name' => 'Admin MiniBook',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567891',
            ]
        );
    }
}
