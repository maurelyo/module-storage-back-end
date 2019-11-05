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
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarNome($arrParams): void
    {
        if (Validator::make($arrParams,
            ['no_atlas' => 'required|string|max:200'])->fails()
        ) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Nome');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarFoto($arrParams): void
    {
        if (Validator::make($arrParams,
            ['tx_foto' => 'nullable|string'])->fails()
        ) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Foto');
        }
    }
}
