<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $existing = DB::table('users')->where('email', 'lioneltala93230@gmail.com')->first();

        if (!$existing) {
            DB::table('users')->insert([
                'name' => 'Shelby Dev',
                'email' => 'lioneltala93230@gmail.com',
                'password' => Hash::make('lioneltala'),  // ⚠️ À changer à la première connexion
                'role' => 'super_admin',
                'is_master' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
