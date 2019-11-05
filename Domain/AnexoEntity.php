<?php

namespace App\Modules\Atlas\Domain;

use App\Core\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AnexoEntity
 * @package App\Modules\Atlas\Domain
 */
class AnexoEntity extends Model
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
    protected $table = 'tb_anexo';
    /**
     * @var string
     */
    protected $primaryKey = 'id_anexo';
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
        'id_anexo',
        'id_config',
        'id_referencia',
        'no_anexo',
        'no_hash',
        'tp_anexo',
        'nu_tamanho',
        'dt_exclusao',
        'dt_alteracao',
        'id_usuario',
    ];
}
