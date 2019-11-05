<?php


namespace App\Modules\Atlas\Domain;


use App\Core\Domain\AbstractRepository;

/**
 * Class AnexoRepository
 * @package App\Modules\Atlas\Domain
 */
class AnexoRepository extends AbstractRepository
{
    /**
     * AnexoRepository constructor.
     */
    public function __construct()
    {
        parent::__construct(new AnexoEntity());
    }
}
