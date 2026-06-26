<?php

namespace App\Repository;

use App\Entity\ActividadLog;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ActividadLog>
 */
class ActividadLogRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ActividadLog::class);
    }

    /** @return ActividadLog[] */
    public function findLatest(int $limit = 10): array
    {
        return $this->createQueryBuilder('a')
            ->addSelect('u')
            ->leftJoin('a.usuario', 'u')
            ->orderBy('a.fecha', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function search(string $q, int $page, string $accion, string $entidad, int $perPage = 30): array
    {
        $qb = $this->createQueryBuilder('a')
            ->addSelect('u')
            ->leftJoin('a.usuario', 'u')
            ->orderBy('a.fecha', 'DESC');

        if ($q !== '') {
            $qb->andWhere('a.descripcion LIKE :q OR u.nombre LIKE :q OR u.apellidos LIKE :q')
               ->setParameter('q', '%' . $q . '%');
        }
        if ($accion !== '') {
            $qb->andWhere('a.accion = :accion')->setParameter('accion', $accion);
        }
        if ($entidad !== '') {
            $qb->andWhere('a.entidad = :entidad')->setParameter('entidad', $entidad);
        }

        $total      = (clone $qb)->select('COUNT(a.id)')->getQuery()->getSingleScalarResult();
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page       = max(1, min($page, $totalPages));

        $items = $qb->setFirstResult(($page - 1) * $perPage)
                    ->setMaxResults($perPage)
                    ->getQuery()
                    ->getResult();

        return compact('items', 'total', 'page', 'totalPages', 'perPage');
    }
}
