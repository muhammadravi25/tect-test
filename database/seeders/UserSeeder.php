<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create(
            [
                'name' => 'admin',
                'username' => 'admin',
                'password' => bcrypt('admin'),
                'role' => RoleEnum::Admin->value,
            ]
        );

        User::create(
            [
                'name' => 'ravi',
                'username' => 'ravi',
                'password' => bcrypt('ravi'),
                'role' => RoleEnum::Customer->value,
            ]
        );
    }
}
