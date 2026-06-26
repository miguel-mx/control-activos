<?php

namespace App\Entity;

use App\Repository\AsignacionHistorialRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AsignacionHistorialRepository::class)]
#[ORM\Table(name: 'asignacion_historial')]
#[ORM\Index(columns: ['asset_id', 'fecha_fin'], name: 'idx_historial_asset_fechafin')]
class AsignacionHistorial
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'asignacionHistoriales')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Asset $asset = null;

    #[ORM\ManyToOne]
    private ?Persona $persona = null;

    #[ORM\ManyToOne]
    private ?Location $location = null;

    #[ORM\ManyToOne]
    private ?TipoPersona $tipoPersona = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $fechaInicio = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $fechaFin = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $notas = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?SystemUser $registradoPor = null;

    public function getId(): ?int { return $this->id; }

    public function getAsset(): ?Asset { return $this->asset; }

    public function setAsset(?Asset $asset): static
    {
        $this->asset = $asset;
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

    public function getNotas(): ?string { return $this->notas; }

    public function setNotas(?string $notas): static
    {
        $this->notas = $notas;
        return $this;
    }

    public function getRegistradoPor(): ?SystemUser { return $this->registradoPor; }

    public function setRegistradoPor(?SystemUser $registradoPor): static
    {
        $this->registradoPor = $registradoPor;
        return $this;
    }

    public function isVigente(): bool
    {
        return $this->fechaFin === null;
    }
}
