<?php


namespace App\Modules\Atlas\Domain;


use App\Core\Domain\AbstractRepository;

/**
 * Class ConfigRepository
 * @package App\Modules\Atlas\Domain
 */
class ConfigRepository extends AbstractRepository
{
    /**
     * ConfigRepository constructor.
     */
    public function __construct()
    {
        parent::__construct(new ConfigEntity());
    }
}
