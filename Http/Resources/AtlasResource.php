<?php

namespace App\Modules\Atlas\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtlasResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
//            'id_atlas'    => $this->id_atlas,
//            'no_atlas'    => $this->no_atlas,
//            'co_cpf'        => $this->co_cpf,
//            'dt_nascimento' => $this->dt_nascimento,
//            'tx_foto'       => $this->tx_foto,
//            'dt_alteracao'  => $this->dt_alteracao,
//            'id_usuario'    => $this->id_usuario,
        ];
    }
}
