<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $user  = Role::firstOrCreate(['name' => 'user']);

        User::factory()->create([
            'name'  => 'Admin',
            'email' => 'admin@example.com',
        ])->assignRole($admin);

        User::factory()->create([
            'name'  => 'User',
            'email' => 'user@example.com',
        ])->assignRole($user);
    }
}
