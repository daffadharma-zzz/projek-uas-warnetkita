<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew([
            'email' => 'admin@warnetkita.com',
        ]);

        $admin->name = 'Administrator';
        $admin->password = 'admin12345';
        $admin->role = 'admin';

        $admin->save();
    }
}