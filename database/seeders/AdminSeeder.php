<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'name'             => 'Administrateur',
            'email'            => 'admin@ensah.ma',
            'password'         => Hash::make('Admin@1234'),
            'role'             => 'admin',
            'enabled'          => 1,
            'locked'           => 0,
            'failed_attempts'  => 0,
            'email_verified_at' => now(),
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);
    }
}