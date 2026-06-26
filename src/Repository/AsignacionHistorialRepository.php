<?php

namespace App\Repository;

use App\Entity\AsignacionHistorial;
use App\Entity\Asset;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<AsignacionHistorial>
 */
class AsignacionHistorialRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AsignacionHistorial::class);
    }

    public function findVigenteParaAsset(Asset $asset): ?AsignacionHistorial
    {
        return $this->findOneBy(['asset' => $asset, 'fechaFin' => null]);
    }

    /** @return AsignacionHistorial[] */
    public function findHistorialParaAsset(Asset $asset): array
    {
        return $this->createQueryBuilder('h')
            ->where('h.asset = :asset')
            ->setParameter('asset', $asset)
            ->orderBy('h.fechaInicio', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /** @return AsignacionHistorial[] */
    public function findLatest(int $limit = 8): array
    {
        return $this->createQueryBuilder('h')
            ->addSelect('a', 'p', 'l', 'u')
            ->join('h.asset', 'a')
            ->leftJoin('h.persona', 'p')
            ->leftJoin('h.location', 'l')
            ->leftJoin('h.registradoPor', 'u')
            ->orderBy('h.fechaInicio', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
