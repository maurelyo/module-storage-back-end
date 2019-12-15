<?php


namespace App\Modules\Atlas\Domain;


use App\Core\Domain\AbstractRepository;
use Illuminate\Support\Facades\DB;

/**
 * Class AnexoRepository
 * @package App\Modules\Atlas\Domain
 */
class AnexoRepository extends AbstractRepository
{
    /**
     * AnexoRepository constructor.
     */
    public function __construct()
    {
        parent::__construct(new AnexoEntity());
    }

    /**
     * @param string $strIdConfig
     * @param string $strIdReferencia
     * @return int
     */
    public function getTotalAnexoConfigReferencia(string $strIdConfig, string $strIdReferencia): int
    {
        return DB::table('tb_anexo as a')
            ->where(['a.id_config' => $strIdConfig, 'a.id_referencia' => $strIdReferencia])
            ->whereNull(['a.dt_exclusao'])->count();

    }
}
