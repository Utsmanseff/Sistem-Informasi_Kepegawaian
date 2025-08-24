<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminUser = User::where('email', 'iqbaledoy@gmail.com')->first();
        if ($adminUser) {
            $adminRole = Role::where('name', 'Admin')->first();
            if ($adminRole) {
                $adminUser->assignRole($adminRole);
                $this->command->info("User '{$adminUser->name}' assigned role '{$adminRole->name}'.");
            } else {
                $this->command->warn("Role 'Admin' not found. Please create it first.");
            }
        }

        $hrdUser = User::where('email', 'rina.lestari@gmail.com')->first();
        if ($hrdUser) {
            $hrdRole = Role::where('name', 'HRD')->first();
            if ($hrdRole) {
                $hrdUser->assignRole($hrdRole);
                $this->command->info("User '{$hrdUser->name}' assigned role '{$hrdRole->name}'.");
            } else {
                $this->command->warn("Role 'HRD' not found. Please create it first.");
            }
        }
    }
}
