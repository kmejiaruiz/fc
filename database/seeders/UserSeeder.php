<?php

namespace Database\Seeders;

use App\Enums\StatusEnum;
use App\Enums\UserRoleEnum;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Kenet Picado',
                'username' => 'kenetpicado1@gmail.com',
                'password' => 'password1A',
                'status' => StatusEnum::ACTIVO,
                'role' => UserRoleEnum::ROOT,
            ],
            [
                'name' => 'Jairo Paniagua',
                'username' => 'jeypaniagua@gmail.com',
                'password' => 'password1A',
                'status' => StatusEnum::ACTIVO,
                'role' => UserRoleEnum::ROOT,
            ],
        ];

        foreach ($users as $user) {
            $created = User::firstOrCreate([
                'username' => $user['username'],
            ], [
                'name' => $user['name'],
                'password' => $user['password'],
                'status' => $user['status'],
            ]);

            $created->assignRole($user['role']);
        }
    }
}
