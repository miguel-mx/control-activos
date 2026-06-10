<?php

namespace App\Repository;

use App\Entity\Persona;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class PersonaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Persona::class);
    }

    /**
     * @return array{items: Persona[], total: int, page: int, perPage: int, totalPages: int}
     */
    public function search(string $q, int $page, int $perPage = 20): array
    {
        $qb = $this->createQueryBuilder('p')
            ->orderBy('p.apellidos', 'ASC')
            ->addOrderBy('p.nombre', 'ASC');

        if ($q !== '') {
            $qb->andWhere(
                $qb->expr()->orX(
                    $qb->expr()->like('LOWER(p.nombre)', ':q'),
                    $qb->expr()->like('LOWER(p.apellidos)', ':q'),
                )
            )->setParameter('q', '%' . mb_strtolower($q) . '%');
        }

        $total = (int) (clone $qb)
            ->select('COUNT(p.id)')
            ->resetDQLPart('orderBy')
            ->getQuery()
            ->getSingleScalarResult();

        $items = $qb
            ->setFirstResult(($page - 1) * $perPage)
            ->setMaxResults($perPage)
            ->getQuery()
            ->getResult();

        $assetCounts = [];
        if (!empty($items)) {
            $ids  = array_map(fn($p) => $p->getId(), $items);
            $rows = $this->createQueryBuilder('p')
                ->select('p.id AS pid, COUNT(a.id) AS cnt')
                ->leftJoin('p.assets', 'a')
                ->where('p.id IN (:ids)')
                ->setParameter('ids', $ids)
                ->groupBy('p.id')
                ->getQuery()
                ->getArrayResult();
            $assetCounts = array_column($rows, 'cnt', 'pid');
        }

        return [
            'items'       => $items,
            'assetCounts' => $assetCounts,
            'total'       => $total,
            'page'        => $page,
            'perPage'     => $perPage,
            'totalPages'  => max(1, (int) ceil($total / $perPage)),
        ];
    }
}
