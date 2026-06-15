<?php

namespace App\Entity;

use App\Repository\AssetRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use DateTimeInterface;
use App\Entity\Mantenimiento;

#[ORM\Entity(repositoryClass: AssetRepository::class)]
#[ORM\Table(name: 'asset')]
class Asset
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 45)]
    private ?string $numeroInventario = null;

    #[ORM\Column(length: 45, nullable: true)]
    private ?string $numeroSerie = null;

    #[Gedmo\Slug(fields: ['numeroInventario'])]
    #[ORM\Column(length: 128, unique: true, nullable: true)]
    private ?string $slug = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $observaciones = null;

    #[ORM\Column]
    private ?bool $activo = true;

    #[ORM\ManyToOne(inversedBy: 'assets')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Marca $marca = null;

    #[ORM\ManyToOne(inversedBy: 'assets')]
    #[ORM\JoinColumn(nullable: false)]
    private ?TipoEquipo $tipoEquipo = null;

    #[ORM\ManyToOne(inversedBy: 'assets')]
    #[ORM\JoinColumn(nullable: false)]
    private ?EstadoEquipo $estadoEquipo = null;

    #[ORM\ManyToOne(inversedBy: 'assets')]
    private ?Persona $persona = null;

    #[ORM\ManyToOne(inversedBy: 'assets')]
    private ?Location $location = null;

    #[ORM\ManyToOne(inversedBy: 'assets')]
    private ?TipoPersona $tipoPersona = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $modelo = null;

    #[ORM\OneToOne(mappedBy: 'asset', cascade: ['persist', 'remove'])]
    private ?ComputerDetail $computerDetail = null;

    #[ORM\OneToOne(mappedBy: 'asset', cascade: ['persist', 'remove'])]
    private ?PrinterDetail $printerDetail = null;

    #[ORM\OneToOne(mappedBy: 'asset', cascade: ['persist', 'remove'])]
    private ?TabletDetail $tabletDetail = null;

    #[ORM\OneToOne(mappedBy: 'asset', cascade: ['persist', 'remove'])]
    private ?ServerDetail $serverDetail = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photoFilename = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?DateTimeInterface $fechaCompra = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?DateTimeInterface $fechaVencimientoGarantia = null;

    #[ORM\OneToMany(mappedBy: 'asset', targetEntity: AsignacionHistorial::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['fechaInicio' => 'DESC'])]
    private Collection $asignacionHistoriales;

    #[ORM\OneToMany(mappedBy: 'asset', targetEntity: Mantenimiento::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['fechaInicio' => 'DESC'])]
    private Collection $mantenimientos;

    public function __construct()
    {
        $this->asignacionHistoriales = new ArrayCollection();
        $this->mantenimientos = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getNumeroInventario(): ?string { return $this->numeroInventario; }

    public function setNumeroInventario(?string $numeroInventario): static
    {
        $this->numeroInventario = $numeroInventario;
        return $this;
    }

    public function getNumeroSerie(): ?string { return $this->numeroSerie; }

    public function setNumeroSerie(?string $numeroSerie): static
    {
        $this->numeroSerie = $numeroSerie;
        return $this;
    }

    public function getSlug(): ?string { return $this->slug; }

    public function getObservaciones(): ?string { return $this->observaciones; }

    public function setObservaciones(?string $observaciones): static
    {
        $this->observaciones = $observaciones;
        return $this;
    }

    public function isActivo(): ?bool { return $this->activo; }

    public function setActivo(bool $activo): static
    {
        $this->activo = $activo;
        return $this;
    }

    public function getMarca(): ?Marca { return $this->marca; }

    public function setMarca(?Marca $marca): static
    {
        $this->marca = $marca;
        return $this;
    }

    public function getTipoEquipo(): ?TipoEquipo { return $this->tipoEquipo; }

    public function setTipoEquipo(?TipoEquipo $tipoEquipo): static
    {
        $this->tipoEquipo = $tipoEquipo;
        return $this;
    }

    public function getEstadoEquipo(): ?EstadoEquipo { return $this->estadoEquipo; }

    public function setEstadoEquipo(?EstadoEquipo $estadoEquipo): static
    {
        $this->estadoEquipo = $estadoEquipo;
        return $this;
    }

    public function getPersona(): ?Persona { return $this->persona; }

    public function setPersona(?Persona $persona): static
    {
        $this->persona = $persona;
        return $this;
    }

    public function getLocation(): ?Location { return $this->location; }

    public function setLocation(?Location $location): static
    {
        $this->location = $location;
        return $this;
    }

    public function getTipoPersona(): ?TipoPersona { return $this->tipoPersona; }

    public function setTipoPersona(?TipoPersona $tipoPersona): static
    {
        $this->tipoPersona = $tipoPersona;
        return $this;
    }

    public function getModelo(): ?string { return $this->modelo; }

    public function setModelo(?string $modelo): static
    {
        $this->modelo = $modelo;
        return $this;
    }

    public function getComputerDetail(): ?ComputerDetail { return $this->computerDetail; }

    public function setComputerDetail(?ComputerDetail $computerDetail): static
    {
        if ($computerDetail === null && $this->computerDetail !== null) {
            $this->computerDetail->setAsset(null);
        }
        if ($computerDetail !== null && $computerDetail->getAsset() !== $this) {
            $computerDetail->setAsset($this);
        }
        $this->computerDetail = $computerDetail;
        return $this;
    }

    public function getPrinterDetail(): ?PrinterDetail { return $this->printerDetail; }

    public function setPrinterDetail(?PrinterDetail $printerDetail): static
    {
        if ($printerDetail === null && $this->printerDetail !== null) {
            $this->printerDetail->setAsset(null);
        }
        if ($printerDetail !== null && $printerDetail->getAsset() !== $this) {
            $printerDetail->setAsset($this);
        }
        $this->printerDetail = $printerDetail;
        return $this;
    }

    public function getTabletDetail(): ?TabletDetail { return $this->tabletDetail; }

    public function setTabletDetail(?TabletDetail $tabletDetail): static
    {
        if ($tabletDetail === null && $this->tabletDetail !== null) {
            $this->tabletDetail->setAsset(null);
        }
        if ($tabletDetail !== null && $tabletDetail->getAsset() !== $this) {
            $tabletDetail->setAsset($this);
        }
        $this->tabletDetail = $tabletDetail;
        return $this;
    }

    public function getServerDetail(): ?ServerDetail { return $this->serverDetail; }

    public function setServerDetail(?ServerDetail $serverDetail): static
    {
        if ($serverDetail === null && $this->serverDetail !== null) {
            $this->serverDetail->setAsset(null);
        }
        if ($serverDetail !== null && $serverDetail->getAsset() !== $this) {
            $serverDetail->setAsset($this);
        }
        $this->serverDetail = $serverDetail;
        return $this;
    }

    public function getPhotoFilename(): ?string { return $this->photoFilename; }

    public function setPhotoFilename(?string $photoFilename): static
    {
        $this->photoFilename = $photoFilename;
        return $this;
    }

    public function getFechaCompra(): ?DateTimeInterface { return $this->fechaCompra; }

    public function setFechaCompra(?DateTimeInterface $fechaCompra): static
    {
        $this->fechaCompra = $fechaCompra;
        return $this;
    }

    public function getFechaVencimientoGarantia(): ?DateTimeInterface { return $this->fechaVencimientoGarantia; }

    public function setFechaVencimientoGarantia(?DateTimeInterface $fechaVencimientoGarantia): static
    {
        $this->fechaVencimientoGarantia = $fechaVencimientoGarantia;
        return $this;
    }

    public function getEdadAnios(): ?int
    {
        return $this->fechaCompra?->diff(new \DateTime())->y;
    }

    /** @return Collection<int, AsignacionHistorial> */
    public function getAsignacionHistoriales(): Collection
    {
        return $this->asignacionHistoriales;
    }

    /** @return Collection<int, Mantenimiento> */
    public function getMantenimientos(): Collection
    {
        return $this->mantenimientos;
    }
}
