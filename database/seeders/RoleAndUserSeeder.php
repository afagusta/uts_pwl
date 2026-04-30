<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class RoleAndUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat Permission (Izin)
        Permission::firstOrCreate(['name' => 'view clothes']);
        Permission::firstOrCreate(['name' => 'create clothes']);
        Permission::firstOrCreate(['name' => 'edit clothes']);
        Permission::firstOrCreate(['name' => 'delete clothes']);

        // 2. Buat Role dan Berikan Permission
        // Manager: Bisa semua (CRUD)
        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $managerRole->givePermissionTo(Permission::all());

        // Staff: Hanya bisa View dan Edit
        $staffRole = Role::firstOrCreate(['name' => 'staff']);
        $staffRole->givePermissionTo(['view clothes', 'edit clothes']);

        // 3. Buat User Contoh dan Hubungkan dengan Role
        // Akun Manager
        $manager = User::firstOrCreate(
            ['email' => 'manager@example.com'], 
            [
                'name' => 'Manager User',
                'password' => Hash::make('password'), 
            ]
        );
        $manager->assignRole($managerRole);

        // Akun Staff
        $staff = User::firstOrCreate(
            ['email' => 'staff@example.com'], 
            [
                'name' => 'Staff User',
                'password' => Hash::make('password'), 
            ]
        );
        $staff->assignRole($staffRole);
    }
}