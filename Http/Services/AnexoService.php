<?php

namespace App\Modules\Atlas\Http\Services;

use App\Modules\Atlas\Domain\AnexoEntity;
use App\Modules\Atlas\Domain\ConfigRepository;
use App\Modules\Atlas\Validate\AnexoValidate;
use DateTime;
use Illuminate\Support\Facades\Auth;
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
     * @var ConfigRepository
     */
    private $configRepository;

    /**
     * AtlasService constructor.
     * @param AnexoValidate $anexoValidate
     * @param ConfigRepository $configRepository
     */
    public function __construct(
        AnexoValidate $anexoValidate,
        ConfigRepository $configRepository
    )
    {
        $this->anexoValidate = $anexoValidate;
        $this->configRepository = $configRepository;
    }

    /**
     * @param array $arrParams
     * @return AnexoEntity
     * @throws \Exception
     */
    public function cadastrar(array $arrParams = array())
    {
        $this->anexoValidate->validar($arrParams);
        $objAnexo = new AnexoEntity();
        $this->popular($objAnexo, $arrParams);
        $objAnexo->save();
        return $objAnexo;
    }

    /**
     * @param AnexoEntity $objAnexo
     * @param array $arrParams
     * @throws \Exception
     */
    private function popular(AnexoEntity $objAnexo, array $arrParams)
    {
        $objConfig = $this->configRepository->findBy(['ds_recurso' => $arrParams['ds_recurso']])->first();
        $strPathFile = $objConfig->in_publico ? 'public/' : '';
        $strPathFile .= $objConfig->id_config;
        $strFullPathFile = Storage::putFile($strPathFile, $arrParams['anexo']);
        $objAnexo->id_config = $objConfig->id_config;
        $objAnexo->id_referencia = $arrParams['id_referencia'];
        $objAnexo->no_anexo = $arrParams['anexo']->getClientOriginalName();
        $objAnexo->no_hash = asset(Storage::url($strFullPathFile));
        $objAnexo->tp_anexo = Storage::mimeType($strFullPathFile);
        $objAnexo->nu_tamanho = Storage::size($strFullPathFile);
        $objAnexo->dt_alteracao = new DateTime;
        $objAnexo->id_usuario = Auth::user()->getAuthIdentifier();
    }
}
