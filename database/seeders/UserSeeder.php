<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          // Clear the table first
        DB::table('users')->truncate();

        DB::table('users')->insert([
            [
                'name' => 'Admin User',
                'email' => 'admin@kinqins.com',
                'role_id' => 1,
                'password' => Hash::make('kinqins@1234'),
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
