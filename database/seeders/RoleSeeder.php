<?php
namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'admin', 'description' => 'This is a role for an administrator.'],
            ['name' => 'user', 'description' => 'This is a role for a normal user.'],
            ['name' => 'doctor', 'description' => 'This is a role for a doctor.'],
            ['name' => 'patient', 'description' => 'This is a role for a patient.'],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}