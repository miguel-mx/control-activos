<?php
namespace App\Entity;

use App\Repository\EquipamentRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\Entity(repositoryClass: EquipamentRepository::class)]
class Equipament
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

    #[ORM\ManyToOne(inversedBy: 'equipaments')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Marca $marca = null;

    #[ORM\ManyToOne(inversedBy: 'equipaments')]
    #[ORM\JoinColumn(nullable: false)]
    private ?TipoEquipo $tipoEquipo = null;

    #[ORM\ManyToOne(inversedBy: 'equipaments')]
    #[ORM\JoinColumn(nullable: false)]
    private ?EstadoEquipo $estadoEquipo = null;

    #[ORM\ManyToOne(inversedBy: 'equipaments')]
    private ?Persona $persona = null;

    #[ORM\ManyToOne(inversedBy: 'equipaments')]
    private ?Location $location = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $modelo = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumeroInventario(): ?string
    {
        return $this->numeroInventario;
    }

    public function setNumeroInventario(?string $numeroInventario): static
    {
        $this->numeroInventario = $numeroInventario;
        return $this;
    }

    public function getNumeroSerie(): ?string
    {
        return $this->numeroSerie;
    }

    public function setNumeroSerie(?string $numeroSerie): static
    {
        $this->numeroSerie = $numeroSerie;
        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getObservaciones(): ?string
    {
        return $this->observaciones;
    }

    public function setObservaciones(?string $observaciones): static
    {
        $this->observaciones = $observaciones;
        return $this;
    }

    public function isActivo(): ?bool
    {
        return $this->activo;
    }

    public function setActivo(bool $activo): static
    {
        $this->activo = $activo;
        return $this;
    }

    public function getMarca(): ?Marca
    {
        return $this->marca;
    }

    public function setMarca(?Marca $marca): static
    {
        $this->marca = $marca;
        return $this;
    }

    public function getTipoEquipo(): ?TipoEquipo
    {
        return $this->tipoEquipo;
    }

    public function setTipoEquipo(?TipoEquipo $tipoEquipo): static
    {
        $this->tipoEquipo = $tipoEquipo;
        return $this;
    }

    public function getEstadoEquipo(): ?EstadoEquipo
    {
        return $this->estadoEquipo;
    }

    public function setEstadoEquipo(?EstadoEquipo $estadoEquipo): static
    {
        $this->estadoEquipo = $estadoEquipo;
        return $this;
    }

    public function getPersona(): ?Persona
    {
        return $this->persona;
    }

    public function setPersona(?Persona $persona): static
    {
        $this->persona = $persona;
        return $this;
    }

    public function getLocation(): ?Location
    {
        return $this->location;
    }

    public function setLocation(?Location $location): static
    {
        $this->location = $location;
        return $this;
    }

    public function getModelo(): ?string
    {
        return $this->modelo;
    }

    public function setModelo(?string $modelo): static
    {
        $this->modelo = $modelo;

        return $this;
    }
}
