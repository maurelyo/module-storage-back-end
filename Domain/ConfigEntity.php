<?php

namespace App\Modules\Atlas\Domain;

use App\Core\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ConfigEntity
 * @package App\Modules\Atlas\Domain
 */
class ConfigEntity extends Model
{
    use Uuids;

    /**
     * @var bool
     */
    public $incrementing = false;
    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;
    /**
     * @var string
     */
    protected $table = 'tb_config';
    /**
     * @var string
     */
    protected $primaryKey = 'id_config';
    /**
     * @var string
     */
    protected $keyType = 'string';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id_config',
        'ds_recurso',
        'tp_permitido',
        'nu_tamanho_limite',
        'nu_quantidade_limite',
        'dt_exclusao',
        'dt_alteracao',
    ];
}
