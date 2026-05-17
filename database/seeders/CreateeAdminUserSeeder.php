<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CreateeAdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // إنشاء المستخدم
        $user = User::create([
            'name' => 'NORA', 
            'email' => 'nora.aal77@Nox.com',
            'password' => bcrypt('123456'),
            'roles_name' => "owner", 
            'Status' => 'مفعل',
        ]);

        // إنشاء الرتب
        $roleOwner = Role::create(['name' => 'owner']);
        Role::create(['name' => 'Admin']);

        // جلب الصلاحيات وربطها
        $permissions = Permission::pluck('id', 'id')->all();
        $roleOwner->syncPermissions($permissions);

        $user->assignRole($roleOwner->id);
    }
}