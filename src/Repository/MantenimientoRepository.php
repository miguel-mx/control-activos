<?php

namespace App\Repository;

use App\Entity\Asset;
use App\Entity\Mantenimiento;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Mantenimiento>
 */
class MantenimientoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Mantenimiento::class);
    }

    public function findVigenteByAsset(Asset $asset): ?Mantenimiento
    {
        return $this->findOneBy(['asset' => $asset, 'fechaFin' => null]);
    }

    public function search(string $q, int $page, array $filters = [], int $perPage = 20): array
    {
        $qb = $this->createQueryBuilder('m')
            ->join('m.asset', 'a')
            ->join('m.tipoMantenimiento', 't')
            ->orderBy('m.fechaInicio', 'DESC');

        if ($q !== '') {
            $qb->andWhere('LOWER(a.numeroInventario) LIKE :q OR LOWER(m.proveedor) LIKE :q OR LOWER(m.problema) LIKE :q')
               ->setParameter('q', '%' . mb_strtolower($q) . '%');
        }

        if (isset($filters['vigente'])) {
            if ($filters['vigente']) {
                $qb->andWhere('m.fechaFin IS NULL');
            } else {
                $qb->andWhere('m.fechaFin IS NOT NULL');
            }
        }

        if (!empty($filters['asset'])) {
            $qb->andWhere('m.asset = :asset')->setParameter('asset', $filters['asset']);
        }

        if (!empty($filters['tipoMantenimiento'])) {
            $qb->andWhere('m.tipoMantenimiento = :tipo')->setParameter('tipo', $filters['tipoMantenimiento']);
        }

        $total = (int) (clone $qb)->select('COUNT(m.id)')->resetDQLPart('orderBy')->getQuery()->getSingleScalarResult();
        $items = $qb->setFirstResult(($page - 1) * $perPage)->setMaxResults($perPage)->getQuery()->getResult();

        return [
            'items'      => $items,
            'total'      => $total,
            'page'       => $page,
            'perPage'    => $perPage,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
        ];
    }
}
