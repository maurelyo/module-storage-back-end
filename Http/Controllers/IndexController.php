<?php

namespace App\Modules\Atlas\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Atlas\Http\Resources\AtlasResource;
use App\Modules\Atlas\Http\Resources\AtlasResourceCollection;
use App\Modules\Atlas\Http\Services\AnexoService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
     * @return AtlasResourceCollection
     */
    public function index()
    {
//        return new AtlasResourceCollection($this->atlasService->listar()->get());
    }

    /**
     * @param Request $request
     * @return AtlasResource
     * @throws Exception
     */
    public function store(Request $request)
    {
        $path = Storage::putFile('avatars', $request->file('anexo'));
        var_dump($path);
        die;
//        return new AtlasResource($this->anexoService->cadastrar($request->all()));
    }

    /**
     * @param $id
     * @param Request $request
     * @return AtlasResource
     * @throws Exception
     */
    public function update($id, Request $request)
    {
//        return new AtlasResource($this->atlasService->alterar($id, $request->all()));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     * @return AtlasResource
     * @throws Exception
     */
    public function destroy($id)
    {
//        return new AtlasResource($this->atlasService->excluir($id));
    }

    /**
     * @param $id
     * @return AtlasResource
     * @throws Exception
     */
    public function show($id)
    {
//        return new AtlasResource($this->atlasService->recuperar($id));
    }
}
