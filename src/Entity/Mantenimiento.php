<?php

namespace App\Entity;

use App\Repository\MantenimientoRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MantenimientoRepository::class)]
#[ORM\Table(name: 'mantenimiento')]
#[ORM\Index(columns: ['asset_id', 'fecha_fin'], name: 'idx_mantenimiento_asset_fechafin')]
class Mantenimiento
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'mantenimientos')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Asset $asset = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?TipoMantenimiento $tipoMantenimiento = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    private ?EstadoEquipo $estadoAnterior = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $problema = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $solucion = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $proveedor = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $costo = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $notas = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $fechaInicio = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $fechaFin = null;

    public function getId(): ?int { return $this->id; }

    public function getAsset(): ?Asset { return $this->asset; }

    public function setAsset(?Asset $asset): static
    {
        $this->asset = $asset;
        return $this;
    }

    public function getTipoMantenimiento(): ?TipoMantenimiento { return $this->tipoMantenimiento; }

    public function setTipoMantenimiento(?TipoMantenimiento $tipoMantenimiento): static
    {
        $this->tipoMantenimiento = $tipoMantenimiento;
        return $this;
    }

    public function getEstadoAnterior(): ?EstadoEquipo { return $this->estadoAnterior; }

    public function setEstadoAnterior(?EstadoEquipo $estadoAnterior): static
    {
        $this->estadoAnterior = $estadoAnterior;
        return $this;
    }

    public function getProblema(): ?string { return $this->problema; }

    public function setProblema(string $problema): static
    {
        $this->problema = $problema;
        return $this;
    }

    public function getSolucion(): ?string { return $this->solucion; }

    public function setSolucion(?string $solucion): static
    {
        $this->solucion = $solucion;
        return $this;
    }

    public function getProveedor(): ?string { return $this->proveedor; }

    public function setProveedor(?string $proveedor): static
    {
        $this->proveedor = $proveedor;
        return $this;
    }

    public function getCosto(): ?string { return $this->costo; }

    public function setCosto(?string $costo): static
    {
        $this->costo = $costo;
        return $this;
    }

    public function getNotas(): ?string { return $this->notas; }

    public function setNotas(?string $notas): static
    {
        $this->notas = $notas;
        return $this;
    }

    public function getFechaInicio(): ?\DateTimeInterface { return $this->fechaInicio; }

    public function setFechaInicio(\DateTimeInterface $fechaInicio): static
    {
        $this->fechaInicio = $fechaInicio;
        return $this;
    }

    public function getFechaFin(): ?\DateTimeInterface { return $this->fechaFin; }

    public function setFechaFin(?\DateTimeInterface $fechaFin): static
    {
        $this->fechaFin = $fechaFin;
        return $this;
    }

    public function isVigente(): bool
    {
        return $this->fechaFin === null;
    }
}
