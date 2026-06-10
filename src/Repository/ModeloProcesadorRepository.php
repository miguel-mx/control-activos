<?php

namespace App\Repository;

use App\Entity\ModeloProcesador;
use App\Enum\CategoriaProcesador;
use App\Enum\FabricanteProcesador;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ModeloProcesador>
 */
class ModeloProcesadorRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ModeloProcesador::class);
    }

    /** @return ModeloProcesador[] */
    public function findActivosPorCategoria(CategoriaProcesador $categoria): array
    {
        return $this->createQueryBuilder('m')
            ->andWhere('m.categoria = :cat')
            ->andWhere('m.activo = true')
            ->setParameter('cat', $categoria)
            ->orderBy('m.fabricante', 'ASC')
            ->addOrderBy('m.nombre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /** @return ModeloProcesador[] */
    public function findActivosPorFabricante(FabricanteProcesador $fabricante): array
    {
        return $this->createQueryBuilder('m')
            ->andWhere('m.fabricante = :fab')
            ->andWhere('m.activo = true')
            ->setParameter('fab', $fabricante)
            ->orderBy('m.nombre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function search(string $q, int $page, int $perPage = 20): array
    {
        $qb = $this->createQueryBuilder('m')
            ->orderBy('m.fabricante', 'ASC')
            ->addOrderBy('m.nombre', 'ASC');
        if ($q !== '') {
            $qb->andWhere('LOWER(m.nombre) LIKE :q')
               ->setParameter('q', '%' . mb_strtolower($q) . '%');
        }
        $total = (int) (clone $qb)->select('COUNT(m.id)')->resetDQLPart('orderBy')->getQuery()->getSingleScalarResult();
        $items = $qb->setFirstResult(($page - 1) * $perPage)->setMaxResults($perPage)->getQuery()->getResult();

        return ['items' => $items, 'total' => $total, 'page' => $page, 'perPage' => $perPage, 'totalPages' => max(1, (int) ceil($total / $perPage))];
    }
}
