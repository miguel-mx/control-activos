<?php

namespace App\Repository;

use App\Entity\EstadoEquipo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<EstadoEquipo>
 */
class EstadoEquipoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EstadoEquipo::class);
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
        $assetCounts = [];
        if (!empty($items)) {
            $ids  = array_map(fn($x) => $x->getId(), $items);
            $rows = $this->createQueryBuilder('e')
                ->select('e.id AS eid, COUNT(a.id) AS cnt')
                ->leftJoin('e.assets', 'a')
                ->where('e.id IN (:ids)')
                ->setParameter('ids', $ids)
                ->groupBy('e.id')
                ->getQuery()
                ->getArrayResult();
            $assetCounts = array_column($rows, 'cnt', 'eid');
        }

        return ['items' => $items,'assetCounts' => $assetCounts,  'total' => $total, 'page' => $page, 'perPage' => $perPage, 'totalPages' => max(1, (int) ceil($total / $perPage))];
    }
}
