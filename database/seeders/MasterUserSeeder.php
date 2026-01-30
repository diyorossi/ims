<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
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
        User::updateOrCreate(
            ['email' => 'master@example.com'],
            [
                'name' => 'Master Admin',
                'email' => 'master@example.com',
                'password' => Hash::make('password'),
                'role' => 'master',
            ]
        );
    }
}
