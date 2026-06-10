<?php

namespace App\Repository;

use App\Entity\SistemaOperativo;
use App\Entity\VersionSO;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<VersionSO>
 */
class VersionSORepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, VersionSO::class);
    }

    /** @return VersionSO[] */
    public function findActivasPorOS(SistemaOperativo $os): array
    {
        return $this->createQueryBuilder('v')
            ->andWhere('v.sistemaOperativo = :os')
            ->andWhere('v.activo = true')
            ->setParameter('os', $os)
            ->orderBy('v.nombre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function search(string $q, int $page, int $perPage = 20): array
    {
        $qb = $this->createQueryBuilder('v')
            ->join('v.sistemaOperativo', 's')
            ->orderBy('s.nombre', 'ASC')
            ->addOrderBy('v.nombre', 'ASC');
        if ($q !== '') {
            $qb->andWhere('LOWER(v.nombre) LIKE :q OR LOWER(s.nombre) LIKE :q')
               ->setParameter('q', '%' . mb_strtolower($q) . '%');
        }
        $total = (int) (clone $qb)->select('COUNT(v.id)')->resetDQLPart('orderBy')->getQuery()->getSingleScalarResult();
        $items = $qb->setFirstResult(($page - 1) * $perPage)->setMaxResults($perPage)->getQuery()->getResult();

        return ['items' => $items, 'total' => $total, 'page' => $page, 'perPage' => $perPage, 'totalPages' => max(1, (int) ceil($total / $perPage))];
    }
}
