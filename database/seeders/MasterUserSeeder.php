<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class MasterUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $masterRole = Role::where('slug', 'master')->first();
        
        User::updateOrCreate(
            ['email' => 'master@example.com'],
            [
                'name' => 'Master Admin',
                'email' => 'master@example.com',
                'password' => Hash::make('password'),
                'role_id' => $masterRole->id,
            ]
        );
    }
}
