<?php


namespace App\Modules\Atlas\Database\Seeds;

use App\Core\Domain\RoleEntity;
use DateTime;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class ModulePermissionSeeder extends Seeder
{
    public function run()
    {
        $array = [
            '\App\Modules\Atlas\Http\Controllers\IndexController@index',
            '\App\Modules\Atlas\Http\Controllers\IndexController@store',
            '\App\Modules\Atlas\Http\Controllers\IndexController@show',
            '\App\Modules\Atlas\Http\Controllers\IndexController@destroy',
        ];

        $arrRoles = Role::all();
        foreach ($array as $strName) {
            DB::table('permissions')->insert([
                'name' => $strName,
                'guard_name' => RoleEntity::GUARD_NAME,
                'created_at' => new DateTime,
                'updated_at' => new DateTime,
            ]);

            // Atribui as novas funcionalidades a todos perfis
            foreach ($arrRoles as $role) {
                $role->givePermissionTo($strName);
            }
        }
    }
}
