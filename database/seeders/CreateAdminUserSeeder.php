<?php
namespace Database\Seeders;
use App\models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class CreateAdminUserSeeder extends Seeder
{
/**
* Run the database seeds.
*
* @return void
*/
public function run()
{
   // مسح cache الصلاحيات
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // إنشاء المستخدم
        $user = User::create([
            'name' => 'Youssef Mohammed',
            'email' => 'jooo@gmail.com',
            'password' => Hash::make('12345678'),
            'roles_name' => ['Admin'],
            'status' => 'مفعل'
        ]);

        // إنشاء الدور مع guard_name
        $role = Role::firstOrCreate([
            'name' => 'Admin',
            'guard_name' => 'web'
        ]);

        // جلب كل الصلاحيات
        $permissions = Permission::pluck('id')->all();
        $role->syncPermissions($permissions);


        foreach($permissions as $permission) {
            DB::table("role_has_permissions")->insert([
                "permission_id" => $permission->id,
                "role_id" => $role->id
            ]);
        }

        // إضافة الدور للمستخدم يدويًا في جدول model_has_roles
        DB::table('model_has_roles')->insert([
            'role_id' => $role->id,
            'model_type' => User::class,
            'model_id' => $user->id
        ]);
}
}
