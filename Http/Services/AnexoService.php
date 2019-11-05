<?php

namespace App\Modules\Atlas\Http\Services;

use App\Modules\Atlas\Domain\AnexoEntity;
use App\Modules\Atlas\Validate\AnexoValidate;
use DateTime;
use Illuminate\Support\Facades\Storage;

/**
 * Class AnexoService
 * @package App\Modules\Atlas\Http\Services
 */
class AnexoService
{
    /**
     * @var AnexoValidate
     */
    private $anexoValidate;

    /**
     * AtlasService constructor.
     * @param AnexoValidate $anexoValidate
     */
    public function __construct(
        AnexoValidate $anexoValidate
    )
    {
        $this->anexoValidate = $anexoValidate;
    }

    /**
     * @param array $arrParams
     * @return AnexoEntity
     * @throws Exception
     */
    public function cadastrar(array $arrParams = array())
    {
        $path = Storage::putFile('avatars', $arrParams['anexo']);
        var_dump($path);
        die;
        $this->anexoValidate->validar($arrParams);
        $objAnexo = new AnexoEntity();
        $this->popular($objAnexo, $arrParams);
        $objAnexo->save();
        return $objAnexo;
    }

    /**
     * @param AnexoEntity $objAnexo
     * @param array $arrParams
     * @throws Exception
     */
    private function popular(AnexoEntity $objAnexo, array $arrParams)
    {
        $objAnexo->no_anexo = $arrParams['no_anexo'];
        $objAnexo->co_cpf = isset($arrParams['co_cpf']) ? $arrParams['co_cpf'] : null;
        $objAnexo->tx_foto = isset($arrParams['tx_foto']) ? $arrParams['tx_foto'] : null;
        $objAnexo->dt_alteracao = new DateTime;
        $objAnexo->id_usuario = Auth::user()->getAuthIdentifier();
    }
}
