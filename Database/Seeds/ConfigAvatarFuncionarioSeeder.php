<?php


namespace App\Modules\Atlas\Database\Seeds;

use DateTime;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConfigAvatarFuncionarioSeeder extends Seeder
{
    public function run()
    {
        DB::table('tb_config')->insert([
            'id_config' => '10488562-ff6b-11e9-8f0b-362b9e155667',
            'ds_recurso' => 'funcionario-foto-perfil',
            'tp_permitido' => 'jpeg,jpg,jpe,png,gif,svg,bmp,webp',
            'nu_tamanho_limite' => 10240,
            'nu_quantidade_limite' => 1,
            'dt_alteracao' => new DateTime,
        ]);
    }
}
