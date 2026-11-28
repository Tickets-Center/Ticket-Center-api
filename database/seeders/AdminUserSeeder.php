<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder; 

use App\Models\User;  
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (config('admin.email') && config('admin.password')) {
            $admin = User::firstOrCreate(
                ['email' => config('admin.email')],
                [
                    'name' => config('admin.name'),
                    'password' => Hash::make(config('admin.password')), 
                    'email_verified_at'  => now(),
                ]
            );
        } 
        $roles = collect([
            Role::create(['name' => 'admin',       'guard_name' => 'web']),
            Role::create(['name' => 'leader',      'guard_name' => 'web']),
            Role::create(['name' => 'dispatcher',  'guard_name' => 'web']),
	        Role::create(['name' => 'technician',  'guard_name' => 'web']),
	        Role::create(['name' => 'employee',  'guard_name' => 'web']),
        ]);

        $admin->assignRole($roles->firstWhere('name', 'admin')); 
    }
}
