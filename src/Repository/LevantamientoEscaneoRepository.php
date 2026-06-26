<?php

namespace App\Repository;

use App\Entity\LevantamientoEscaneo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<LevantamientoEscaneo>
 */
class LevantamientoEscaneoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LevantamientoEscaneo::class);
    }
}
