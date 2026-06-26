<?php

namespace App\Entity;

use App\Repository\LevantamientoUbicacionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LevantamientoUbicacionRepository::class)]
#[ORM\Table(name: 'levantamiento_ubicacion')]
class LevantamientoUbicacion
{
    public const ESTADO_PENDIENTE   = 'pendiente';
    public const ESTADO_EN_PROGRESO = 'en_progreso';
    public const ESTADO_CERRADA     = 'cerrada';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'ubicaciones')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Levantamiento $levantamiento = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Location $location = null;

    #[ORM\Column(length: 20)]
    private string $estado = self::ESTADO_PENDIENTE;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $iniciadoEn = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $cerradoEn = null;

    #[ORM\ManyToOne]
    private ?SystemUser $responsable = null;

    #[ORM\OneToMany(mappedBy: 'levantamientoUbicacion', targetEntity: LevantamientoEscaneo::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['registradoEn' => 'ASC'])]
    private Collection $escaneos;

    public function __construct()
    {
        $this->escaneos = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getLevantamiento(): ?Levantamiento { return $this->levantamiento; }

    public function setLevantamiento(?Levantamiento $levantamiento): static
    {
        $this->levantamiento = $levantamiento;
        return $this;
    }

    public function getLocation(): ?Location { return $this->location; }

    public function setLocation(?Location $location): static
    {
        $this->location = $location;
        return $this;
    }

    public function getEstado(): string { return $this->estado; }

    public function setEstado(string $estado): static
    {
        $this->estado = $estado;
        return $this;
    }

    public function isPendiente(): bool { return $this->estado === self::ESTADO_PENDIENTE; }
    public function isEnProgreso(): bool { return $this->estado === self::ESTADO_EN_PROGRESO; }
    public function isCerrada(): bool { return $this->estado === self::ESTADO_CERRADA; }

    public function getIniciadoEn(): ?\DateTimeInterface { return $this->iniciadoEn; }

    public function setIniciadoEn(?\DateTimeInterface $iniciadoEn): static
    {
        $this->iniciadoEn = $iniciadoEn;
        return $this;
    }

    public function getCerradoEn(): ?\DateTimeInterface { return $this->cerradoEn; }

    public function setCerradoEn(?\DateTimeInterface $cerradoEn): static
    {
        $this->cerradoEn = $cerradoEn;
        return $this;
    }

    public function getResponsable(): ?SystemUser { return $this->responsable; }

    public function setResponsable(?SystemUser $responsable): static
    {
        $this->responsable = $responsable;
        return $this;
    }

    /** @return Collection<int, LevantamientoEscaneo> */
    public function getEscaneos(): Collection { return $this->escaneos; }

    public function getTotalEsperados(): int
    {
        return $this->location?->getAssets()->filter(fn(Asset $a) => $a->isActivo())->count() ?? 0;
    }

    public function getVerificados(): Collection
    {
        return $this->escaneos->filter(
            fn(LevantamientoEscaneo $e) => $e->getTipo() === LevantamientoEscaneo::TIPO_VERIFICADO
        );
    }

    public function getNoPertenece(): Collection
    {
        return $this->escaneos->filter(
            fn(LevantamientoEscaneo $e) => $e->getTipo() === LevantamientoEscaneo::TIPO_NO_PERTENECE
        );
    }

    public function getNuevos(): Collection
    {
        return $this->escaneos->filter(
            fn(LevantamientoEscaneo $e) => $e->getTipo() === LevantamientoEscaneo::TIPO_NUEVO
        );
    }

    public function getFaltantes(): Collection
    {
        $verificadosIds = $this->getVerificados()
            ->map(fn(LevantamientoEscaneo $e) => $e->getAsset()?->getId())
            ->filter(fn($id) => $id !== null)
            ->toArray();

        return $this->location->getAssets()->filter(
            fn(Asset $a) => $a->isActivo() && !in_array($a->getId(), $verificadosIds, true)
        );
    }

    public function getPorcentajeVerificado(): int
    {
        $total = $this->getTotalEsperados();
        if ($total === 0) {
            return 100;
        }
        return (int) round(($this->getVerificados()->count() / $total) * 100);
    }

    public function isAssetYaEscaneado(int $assetId): bool
    {
        foreach ($this->escaneos as $e) {
            if ($e->getAsset()?->getId() === $assetId) {
                return true;
            }
        }
        return false;
    }
}
