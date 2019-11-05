<?php

namespace App\Modules\Atlas\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Atlas\Http\Resources\AnexoResource;
use App\Modules\Atlas\Http\Resources\AnexoResourceCollection;
use App\Modules\Atlas\Http\Services\AnexoService;
use Exception;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    /**
     * @var AnexoService
     */
    private $anexoService;

    /**
     * IndexController constructor.
     * @param AnexoService $anexoService
     */
    public function __construct(AnexoService $anexoService)
    {
        $this->anexoService = $anexoService;
    }

    /**
     * Lista Atlass
     * @return AnexoResourceCollection
     */
    public function index()
    {
//        return new AnexoResourceCollection($this->atlasService->listar()->get());
    }

    /**
     * @param Request $request
     * @return AnexoResource
     * @throws Exception
     */
    public function store(Request $request)
    {
        return new AnexoResource($this->anexoService->cadastrar($request->all()));
    }

    /**
     * @param $id
     * @param Request $request
     * @return AnexoResource
     * @throws Exception
     */
    public function update($id, Request $request)
    {
//        return new AnexoResource($this->atlasService->alterar($id, $request->all()));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     * @return AnexoResource
     * @throws Exception
     */
    public function destroy($id)
    {
//        return new AnexoResource($this->atlasService->excluir($id));
    }

    /**
     * @param $id
     * @return AnexoResource
     * @throws Exception
     */
    public function show($id)
    {
//        return new AnexoResource($this->atlasService->recuperar($id));
    }
}
