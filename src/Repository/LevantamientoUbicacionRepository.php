<?php

namespace App\Repository;

use App\Entity\LevantamientoUbicacion;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<LevantamientoUbicacion>
 */
class LevantamientoUbicacionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LevantamientoUbicacion::class);
    }
}
