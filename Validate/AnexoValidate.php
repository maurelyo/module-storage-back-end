<?php


namespace App\Modules\Atlas\Validate;


use App\Core\Exceptions\BusinessException;
use App\Core\Validate\AbstractValidate;
use App\Modules\Atlas\Domain\AnexoRepository;
use Illuminate\Support\Facades\Validator;
use stdClass;

/**
 * Class AnexoValidate
 * @package App\Modules\Atlas\Validate
 */
class AnexoValidate extends AbstractValidate
{
    /**
     * @var AnexoRepository
     */
    private $anexoRepository;

    /**
     * AnexoValidate constructor.
     * @param AnexoRepository $anexoRepository
     */
    public function __construct(AnexoRepository $anexoRepository)
    {
        $this->anexoRepository = $anexoRepository;
    }

    /**
     * @param array $arrParams
     */
    public function validar(array $arrParams = array()): void
    {
        $this->validarAnexo($arrParams);
        $this->validarConfig($arrParams);
        $this->validarReferencia($arrParams);
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarAnexo($arrParams): void
    {
        if (Validator::make($arrParams,
            ['anexo' => 'required|file'])->fails()
        ) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Anexo');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarConfig($arrParams): void
    {
        if (Validator::make($arrParams,
            ['ds_recurso' => 'required|string|max:200|exists:tb_config,ds_recurso'])->fails()
        ) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Recurso');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarReferencia($arrParams): void
    {
        if (Validator::make($arrParams,
            ['id_referencia' => 'required|uuid'])->fails()
        ) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Referência');
        }
    }

    /**
     * @param stdClass $objConfig
     * @param $arrParams
     */
    public function validarConfiguracao(stdClass $objConfig, $arrParams): void
    {
        if (!empty($objConfig->tp_permitido) && Validator::make($arrParams,
                ['anexo' => 'required|file|mimes:' . $objConfig->tp_permitido])->fails()
        ) {
            throw new BusinessException(
                BusinessException::CUSTOMIZED,
                'Extensão de Anexo não permitido');
        }

        if (!empty($objConfig->nu_tamanho_limite) && Validator::make($arrParams,
                ['anexo' => 'required|file|max:' . $objConfig->nu_tamanho_limite])->fails()
        ) {
            throw new BusinessException(
                BusinessException::CUSTOMIZED,
                'Tamanho do Anexo excede o limite permitido');
        }

        if (!empty($objConfig->nu_quantidade_limite)) {
            $this->validarReferencia($arrParams);
            $intQtdeCadastrado = $this->anexoRepository->getTotalAnexoConfigReferencia(
                $objConfig->id_config,
                $arrParams['id_referencia']
            );
            if ($intQtdeCadastrado >= $objConfig->nu_quantidade_limite) {
                throw new BusinessException(
                    BusinessException::CUSTOMIZED,
                    'Limite de Anexos excedido');
            }
        }
    }
}
