<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        Role::create([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);
        Role::create([
            'name' => 'guest',
            'guard_name' => 'web',
        ]);
        Role::create([
            'name' => 'front desk',
            'guard_name' => 'web',
        ]);
        $user = User::factory()->create([
            'name' => 'Admin Account',
            'email' => 'admin@mfm.com',
            'password' => Hash::make('12345678'),
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $user->assignRole('admin');

        //sees role
    }
}
