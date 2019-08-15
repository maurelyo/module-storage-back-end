<?php


namespace App\Modules\Cliente\Database\Seeds;

use App\Core\Domain\RoleEntity;
use DateTime;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModulePermissionSeeder extends Seeder
{
    public function run()
    {
        $array = [
            '\App\Modules\Cliente\Http\Controllers\IndexController@index',
            '\App\Modules\Cliente\Http\Controllers\IndexController@store',
            '\App\Modules\Cliente\Http\Controllers\IndexController@show',
            '\App\Modules\Cliente\Http\Controllers\IndexController@update',
            '\App\Modules\Cliente\Http\Controllers\IndexController@destroy',
        ];
        foreach ($array as $strName) {
            DB::table('permissions')->insert([
                'name' => $strName,
                'guard_name' => RoleEntity::GUARD_NAME,
                'created_at' => new DateTime,
                'updated_at' => new DateTime,
            ]);
        }
    }
}
