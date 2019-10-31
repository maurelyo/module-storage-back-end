<?php


namespace App\Modules\Atlas\Validate;


use App\Core\Exceptions\BusinessException;
use App\Core\Validate\AbstractValidate;
use Illuminate\Support\Facades\Validator;

/**
 * Class AtlasValidate
 * @package App\Modules\Atlas\Validate
 */
class AtlasValidate extends AbstractValidate
{
    /**
     * @param array $arrParams
     * @param null $strIdAtlas
     */
    public function validar(array $arrParams = array(), $strIdAtlas = null): void
    {
        $this->validarNome($arrParams);
        $this->validarCpfUnico($arrParams, 'tb_atlas', $strIdAtlas);
        $this->validarCpf($arrParams, 'tb_atlas', $strIdAtlas);
        $this->validarDataNascimento($arrParams);
        $this->validarFoto($arrParams);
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
