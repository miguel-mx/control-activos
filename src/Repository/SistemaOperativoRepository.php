<?php

namespace App\Repository;

use App\Entity\SistemaOperativo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SistemaOperativo>
 */
class SistemaOperativoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SistemaOperativo::class);
    }

    /** @return SistemaOperativo[] */
    public function findActivos(): array
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.activo = true')
            ->orderBy('s.nombre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function search(string $q, int $page, int $perPage = 20): array
    {
        $qb = $this->createQueryBuilder('s')->orderBy('s.nombre', 'ASC');
        if ($q !== '') {
            $qb->andWhere('LOWER(s.nombre) LIKE :q')
               ->setParameter('q', '%' . mb_strtolower($q) . '%');
        }
        $total = (int) (clone $qb)->select('COUNT(s.id)')->resetDQLPart('orderBy')->getQuery()->getSingleScalarResult();
        $items = $qb->setFirstResult(($page - 1) * $perPage)->setMaxResults($perPage)->getQuery()->getResult();

        return ['items' => $items, 'total' => $total, 'page' => $page, 'perPage' => $perPage, 'totalPages' => max(1, (int) ceil($total / $perPage))];
    }
}
