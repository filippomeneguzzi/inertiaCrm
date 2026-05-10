<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $user  = Role::firstOrCreate(['name' => 'user']);

        $adminUser = User::factory()->create([
            'name'  => 'Admin',
            'email' => 'admin@example.com',
        ])->assignRole($admin);

        User::factory()->create([
            'name'  => 'User',
            'email' => 'user@example.com',
        ])->assignRole($user);

        $companies = [
            ['name' => 'Acme Srl', 'email' => 'info@acme.it', 'phone' => '02 1234567', 'website' => 'https://acme.it'],
            ['name' => 'Beta Technologies', 'email' => 'hello@beta.io', 'phone' => '06 9876543', 'website' => 'https://beta.io'],
            ['name' => 'Gamma Studio', 'email' => 'studio@gamma.com', 'phone' => null, 'website' => null],
        ];

        foreach ($companies as $data) {
            Company::create([...$data, 'user_id' => $adminUser->id]);
        }
    }
}
