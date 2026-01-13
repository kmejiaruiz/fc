<?php

namespace Database\Seeders;

use App\Jobs\SyncRolePermissionJob;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SyncRolePermissionJob::dispatchSync();
    }
}
