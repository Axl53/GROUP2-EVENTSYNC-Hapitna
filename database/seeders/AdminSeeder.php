<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Delete existing admin with this email to avoid unique constraint
        Admin::where('email', 'admin@example.com')->delete();

        // Create fresh admin
        Admin::create([
            'name' => 'System Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('ChangeMe123!'),
        ]);
    }
}
