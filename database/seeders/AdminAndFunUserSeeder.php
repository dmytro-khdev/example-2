<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminAndFunUserSeeder extends Seeder
{
    const CRUD_PERMISSIONS = ['list', 'show', 'create', 'update', 'delete'];
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $permission = Permission::factory()->create([
            'group' => 'User',
            'description' => 'he he ha ha',
            'permission' => 'admin.have.fun',
        ]);

        $role = Role::factory()->create([
            'name' => 'Fun',
        ]);

        $role->permissions()->sync([$permission->id]);

        $user = User::factory()->create([
            'name' => 'Admin&Fun',
            'email' => 'fun@demo1234.com',
            'email_verified_at' => Carbon::now(),
            'password' => Hash::make('demo1234'),
        ]);

        $user->roles()->sync(Role::all()->pluck('id'));
    }
}
