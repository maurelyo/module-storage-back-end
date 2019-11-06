<?php


namespace App\Modules\Atlas\Validate;


use App\Core\Exceptions\BusinessException;
use App\Core\Validate\AbstractValidate;
use Illuminate\Support\Facades\Validator;

/**
 * Class AnexoValidate
 * @package App\Modules\Atlas\Validate
 */
class AnexoValidate extends AbstractValidate
{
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
            ['anexo' => 'file'])->fails()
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
}
