<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DevUserSeeder extends Seeder
{
    /**
     * Run the database seeds for the local dev account.
     */
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['username' => 'alfinaswar'],
            [
                'name' => 'Alfin Dev',
                'password' => Hash::make('alfinaswar'),
                'role' => 'supervisor',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
