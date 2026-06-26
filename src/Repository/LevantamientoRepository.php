<?php

namespace App\Repository;

use App\Entity\Levantamiento;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Levantamiento>
 */
class LevantamientoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Levantamiento::class);
    }

    /** @return Levantamiento[] */
    public function findAllOrderedByRecent(): array
    {
        return $this->createQueryBuilder('l')
            ->orderBy('l.fechaInicio', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
