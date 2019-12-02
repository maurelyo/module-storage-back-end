<?php

namespace App\Modules\Atlas\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AnexoResource extends JsonResource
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
            'id_anexo' => $this->id_anexo,
            'id_config' => $this->id_config,
            'id_referencia' => $this->id_referencia,
            'no_anexo' => $this->no_anexo,
            'no_hash' => $this->no_hash,
            'no_url' => $this->no_url,
            'tp_anexo' => $this->tp_anexo,
            'nu_tamanho' => $this->nu_tamanho,
            'dt_alteracao' => $this->dt_alteracao,
            'id_usuario' => $this->id_usuario,
        ];
    }
}
