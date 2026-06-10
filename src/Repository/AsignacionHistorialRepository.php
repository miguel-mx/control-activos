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
}
