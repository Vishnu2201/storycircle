<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        if (!User::where('email','admin@storycircle.com')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@storycircle.com',
                'password' => Hash::make('password'),
            ]);
        }
    }
}
