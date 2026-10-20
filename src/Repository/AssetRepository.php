<?php

namespace App\Repository;

use App\Entity\Asset;
use App\Entity\EstadoEquipo;
use App\Entity\Marca;
use App\Entity\TipoEquipo;
use App\Entity\TipoPersona;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Asset>
 */
class AssetRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Asset::class);
    }

    /**
     * @param array{marca?: Marca|null, tipoEquipo?: TipoEquipo|null, estadoEquipo?: EstadoEquipo|null, tipoPersona?: TipoPersona|null} $filters
     * @return array{items: Asset[], total: int, page: int, perPage: int, totalPages: int}
     */
    public function search(string $q, int $page, int $perPage = 20, array $filters = []): array
    {
        $qb = $this->createQueryBuilder('e')
            ->leftJoin('e.marca', 'm')
            ->leftJoin('e.tipoEquipo', 't')
            ->leftJoin('e.estadoEquipo', 's')
            ->leftJoin('e.location', 'l')
            ->leftJoin('e.persona', 'p')
            ->leftJoin('e.tipoPersona', 'tp')
            ->addSelect('m', 't', 's', 'l', 'p', 'tp')
            ->orderBy('e.id', 'DESC');

        if ($q !== '') {
            $conditions = $qb->expr()->orX(
                $qb->expr()->like('LOWER(e.numeroInventario)', ':q'),
                $qb->expr()->like('LOWER(e.numeroSerie)', ':q'),
                $qb->expr()->like('LOWER(e.modelo)', ':q'),
                $qb->expr()->like('LOWER(m.nombre)', ':q'),
                $qb->expr()->like('LOWER(t.nombre)', ':q'),
                $qb->expr()->like('LOWER(s.nombre)', ':q'),
                $qb->expr()->like('LOWER(COALESCE(p.nombre, \'\'))', ':q'),
                $qb->expr()->like('LOWER(COALESCE(p.apellidos, \'\'))', ':q'),
                $qb->expr()->like('LOWER(COALESCE(l.nombre, \'\'))', ':q'),
            );
            $qb->setParameter('q', '%' . mb_strtolower($q) . '%');

            // Si la búsqueda es numérica, también comparar sin ceros a la izquierda,
            // porque numeroInventario/numeroSerie se guardan sin ellos.
            $qSinCeros = ltrim($q, '0');
            if (ctype_digit($q) && $qSinCeros !== '' && $qSinCeros !== $q) {
                $conditions->add($qb->expr()->like('LOWER(e.numeroInventario)', ':qSinCeros'));
                $conditions->add($qb->expr()->like('LOWER(e.numeroSerie)', ':qSinCeros'));
                $qb->setParameter('qSinCeros', '%' . $qSinCeros . '%');
            }

            $qb->andWhere($conditions);
        }

        $marca        = $filters['marca']        ?? null;
        $tipoEquipo   = $filters['tipoEquipo']   ?? null;
        $estadoEquipo = $filters['estadoEquipo'] ?? null;
        $tipoPersona  = $filters['tipoPersona']  ?? null;

        if ($marca !== null) {
            $qb->andWhere('e.marca = :marca')->setParameter('marca', $marca->getId());
        }
        if ($tipoEquipo !== null) {
            $qb->andWhere('e.tipoEquipo = :tipo')->setParameter('tipo', $tipoEquipo->getId());
        }
        if ($estadoEquipo !== null) {
            $qb->andWhere('e.estadoEquipo = :estado')->setParameter('estado', $estadoEquipo->getId());
        }
        if ($tipoPersona !== null) {
            $qb->andWhere('e.tipoPersona = :tipoPersona')->setParameter('tipoPersona', $tipoPersona->getId());
        }

        $total = (int) (clone $qb)
            ->select('COUNT(DISTINCT e.id)')
            ->resetDQLPart('orderBy')
            ->getQuery()
            ->getSingleScalarResult();

        $items = $qb
            ->setFirstResult(($page - 1) * $perPage)
            ->setMaxResults($perPage)
            ->getQuery()
            ->getResult();

        return [
            'items'      => $items,
            'total'      => $total,
            'page'       => $page,
            'perPage'    => $perPage,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
        ];
    }

    /**
     * Activo cuyo N° de inventario o N° de serie coincide exactamente con $q
     * (sin distinguir mayúsculas ni ceros a la izquierda). Devuelve null si no
     * hay coincidencia o si es ambigua (más de un activo).
     */
    public function findOneByExactIdentifier(string $q): ?Asset
    {
        $q = mb_strtolower(trim($q));
        if ($q === '') {
            return null;
        }

        $values = [$q];
        $qSinCeros = ltrim($q, '0');
        if (ctype_digit($q) && $qSinCeros !== '' && $qSinCeros !== $q) {
            $values[] = $qSinCeros;
        }

        $matches = $this->createQueryBuilder('e')
            ->where('LOWER(e.numeroInventario) IN (:values)')
            ->orWhere('LOWER(e.numeroSerie) IN (:values)')
            ->setParameter('values', $values)
            ->setMaxResults(2)
            ->getQuery()
            ->getResult();

        return count($matches) === 1 ? $matches[0] : null;
    }

    public function getDashboardStats(): array
    {
        $total = $this->count([]);

        $byEstado = $this->createQueryBuilder('a')
            ->select('s.nombre AS nombre, COUNT(a.id) AS total')
            ->join('a.estadoEquipo', 's')
            ->groupBy('s.id, s.nombre')
            ->orderBy('total', 'DESC')
            ->getQuery()
            ->getArrayResult();

        $byTipo = $this->createQueryBuilder('a')
            ->select('t.nombre AS nombre, COUNT(a.id) AS total')
            ->join('a.tipoEquipo', 't')
            ->groupBy('t.id, t.nombre')
            ->orderBy('total', 'DESC')
            ->getQuery()
            ->getArrayResult();

        $recent = $this->createQueryBuilder('a')
            ->leftJoin('a.marca', 'm')
            ->leftJoin('a.tipoEquipo', 't')
            ->leftJoin('a.estadoEquipo', 's')
            ->addSelect('m', 't', 's')
            ->orderBy('a.id', 'DESC')
            ->setMaxResults(5)
            ->getQuery()
            ->getResult();

        return ['total' => $total, 'byEstado' => $byEstado, 'byTipo' => $byTipo, 'recent' => $recent];
    }
}
