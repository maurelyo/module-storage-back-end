<?php

namespace App\Modules\Atlas\Http\Services;

/**
 * Class AnexoService
 * @package App\Modules\Atlas\Http\Services
 */
class AnexoService
{
//    use U;
//    /**
//     * @var AtlasRepository
//     */
//    private $atlasRepository;
//    /**
//     * @var AtlasValidate
//     */
//    private $atlasValidate;
//
//    /**
//     * AtlasService constructor.
//     * @param AtlasRepository $atlasRepository
//     * @param AtlasValidate $atlasValidate
//     */
//    public function __construct(
//        AtlasRepository $atlasRepository,
//        ClienteValidate $clienteValidate
//    ) {
//        $this->clienteRepository = $clienteRepository;
//        $this->clienteValidate = $clienteValidate;
//    }
//
//    /**
//     * @return mixed
//     */
//    public function listar()
//    {
//        return $this->clienteRepository->all();
//    }
//
//    /**
//     * @param array $arrParams
//     * @return ClienteEntity
//     * @throws Exception
//     */
//    public function cadastrar(array $arrParams = array())
//    {
//        $this->clienteValidate->validar($arrParams);
//        $objCliente = new ClienteEntity();
//        $this->popular($objCliente, $arrParams);
//        $objCliente->save();
//        return $objCliente;
//    }
//
//    /**
//     * @param $id
//     * @param array $arrParams
//     * @return mixed
//     * @throws Exception
//     */
//    public function alterar($id, array $arrParams = array())
//    {
//        $this->clienteValidate->validar($arrParams, $id);
//        $objCliente = $this->recuperar($id);
//        $this->popular($objCliente, $arrParams);
//        $objCliente->save();
//        return $objCliente;
//    }
//
//    /**
//     * @param $id
//     * @return mixed
//     * @throws Exception
//     */
//    public function excluir($id)
//    {
//        $objCliente = $this->recuperar($id);
//        $this->clienteRepository->delete($id);
//        return $objCliente;
//    }
//
//    /**
//     * @param $id
//     * @return ClienteEntity
//     */
//    public function recuperar($id): ClienteEntity
//    {
//        $this->clienteValidate->validarUuid($id);
//        $objCliente = $this->clienteRepository->find($id);
//        if (!$objCliente) {
//            throw new BusinessException(BusinessException::INVALID_ID, 'Cliente', 404);
//        }
//        return $objCliente;
//    }
//
//    /**
//     * @param ClienteEntity $objCliente
//     * @param array $arrParams
//     * @throws Exception
//     */
//    private function popular(ClienteEntity $objCliente, array $arrParams)
//    {
//        $objCliente->no_cliente     = $arrParams['no_cliente'];
//        $objCliente->co_cpf = isset($arrParams['co_cpf']) ? $arrParams['co_cpf'] : null;
//        $objCliente->dt_nascimento  = isset($arrParams['dt_nascimento']) ? U::convertDate($arrParams['dt_nascimento']) : null;
//        $objCliente->tx_foto = isset($arrParams['tx_foto']) ? $arrParams['tx_foto'] : null;
//        $objCliente->dt_alteracao   = new DateTime;
//        $objCliente->id_usuario     = Auth::user()->getAuthIdentifier();
//    }
}
