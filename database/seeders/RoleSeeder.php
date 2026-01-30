<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles = [
            [
                'name' => 'Master',
                'slug' => 'master',
                'description' => 'Master user with full system access including user management and all administrative functions.',
            ],
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Administrator user with access to upload and manage their own images.',
            ],
        ];

        foreach ($roles as $roleData) {
            Role::firstOrCreate(
                ['slug' => $roleData['slug']],
                $roleData
            );
        }
    }
}
