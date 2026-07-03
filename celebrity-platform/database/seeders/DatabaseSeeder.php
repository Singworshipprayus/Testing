<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $supporterRole = Role::firstOrCreate(['name' => 'supporter']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@samchis.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('Samchis.1'),
            ]
        );

        if (! $admin->hasRole($adminRole)) {
            $admin->assignRole($adminRole);
        }

        $supporter = User::firstOrCreate(
            ['email' => 'test@samchis.com'],
            [
                'name' => 'Test Supporter',
                'password' => bcrypt('Samchis.1'),
            ]
        );

        if (! $supporter->hasRole($supporterRole)) {
            $supporter->assignRole($supporterRole);
        }
    }
}
