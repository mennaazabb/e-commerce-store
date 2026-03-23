<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'menna azab',
            'email' => 'menna@gmail.com',
            'password' => Hash::make(value: 'password'),
            'phone_number' => '123456789'
        ]);

        DB::table('users')->insert([
            'name' => 'System Admin',
            'email' => 'Admin@gmail.com',
            'password' => Hash::make('password'),
            'phone_number' => '987654321'
        ]);
    }
}
