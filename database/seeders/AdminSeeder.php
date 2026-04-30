<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@telkomsel.ac.id'],
            [
                'name' => 'Admin Bot',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'approved',
                'password_reset_approved' => true,
            ]
        );
    }
}
