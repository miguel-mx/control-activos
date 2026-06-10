<?php

namespace App\Repository;

use App\Entity\TipoMantenimiento;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TipoMantenimiento>
 */
class TipoMantenimientoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TipoMantenimiento::class);
    }

    public function search(string $q, int $page, int $perPage = 20): array
    {
        $qb = $this->createQueryBuilder('e')->orderBy('e.nombre', 'ASC');
        if ($q !== '') {
            $qb->andWhere('LOWER(e.nombre) LIKE :q')
               ->setParameter('q', '%' . mb_strtolower($q) . '%');
        }
        $total = (int) (clone $qb)->select('COUNT(e.id)')->resetDQLPart('orderBy')->getQuery()->getSingleScalarResult();
        $items = $qb->setFirstResult(($page - 1) * $perPage)->setMaxResults($perPage)->getQuery()->getResult();
        return ['items' => $items, 'total' => $total, 'page' => $page, 'perPage' => $perPage, 'totalPages' => max(1, (int) ceil($total / $perPage))];
    }
}
