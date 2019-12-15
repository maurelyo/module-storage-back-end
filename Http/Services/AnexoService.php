<?php

namespace App\Modules\Atlas\Http\Services;

use App\Core\Console\Commands\ImportCSV;
use App\Core\Exceptions\BusinessException;
use App\Modules\Atlas\Domain\AnexoEntity;
use App\Modules\Atlas\Domain\AnexoRepository;
use App\Modules\Atlas\Domain\ConfigRepository;
use App\Modules\Atlas\Validate\AnexoValidate;
use DateTime;
use Exception;
use Illuminate\Support\Facades\Artisan;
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
     * @var AnexoRepository
     */
    private $anexoRepository;

    /**
     * AtlasService constructor.
     * @param AnexoValidate $anexoValidate
     * @param ConfigRepository $configRepository
     * @param AnexoRepository $anexoRepository
     */
    public function __construct(
        AnexoValidate $anexoValidate,
        ConfigRepository $configRepository,
        AnexoRepository $anexoRepository
    )
    {
        $this->anexoValidate = $anexoValidate;
        $this->configRepository = $configRepository;
        $this->anexoRepository = $anexoRepository;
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

        $this->commandImport($objAnexo);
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
        $this->anexoValidate->validarConfiguracao($objConfig, $arrParams);

        $strDisk = $objConfig->in_publico ? 'public' : 'local';
        $strFullPathFile = Storage::disk($strDisk)->putFile($objConfig->id_config, $arrParams['anexo']);

        $objAnexo->id_config = $objConfig->id_config;
        $objAnexo->id_referencia = $arrParams['id_referencia'];
        $objAnexo->no_anexo = $arrParams['anexo']->getClientOriginalName();
        $objAnexo->no_hash = $strFullPathFile;
        $objAnexo->no_url = asset(Storage::url($strFullPathFile));
        $objAnexo->tp_anexo = Storage::disk($strDisk)->mimeType($strFullPathFile);
        $objAnexo->nu_tamanho = Storage::disk($strDisk)->size($strFullPathFile);
        $objAnexo->dt_alteracao = new DateTime;
        $objAnexo->id_usuario = Auth::user()->getAuthIdentifier();
    }

    /**
     * @param $id
     * @return mixed
     * @throws Exception
     */
    public function excluir($id)
    {
        $objAnexo = $this->recuperar($id);
        $this->anexoRepository->delete($id);
        Storage::delete($objAnexo->no_hash);
        return $objAnexo instanceof AnexoEntity;
    }

    /**
     * @param $id
     * @return AnexoEntity
     */
    public function recuperar($id): AnexoEntity
    {
        $this->anexoValidate->validarUuid($id);
        $objAnexo = $this->anexoRepository->find($id);
        if (!$objAnexo) {
            throw new BusinessException(BusinessException::INVALID_ID, 'Anexo', 404);
        }
        return $objAnexo;
    }

    /**
     * Realiza a carga
     * @param AnexoEntity $objAnexo
     */
    private function commandImport(AnexoEntity $objAnexo): void
    {
        if ($objAnexo->id_config === ImportCSV::ID_CONFIG_PATH) {
            Artisan::call('import:csv', [
                'file_name' => $objAnexo->no_hash
            ]);
        }
    }
}
