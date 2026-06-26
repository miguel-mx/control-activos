<?php

namespace App\Entity;

use App\Repository\LevantamientoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\Entity(repositoryClass: LevantamientoRepository::class)]
#[ORM\Table(name: 'levantamiento')]
class Levantamiento
{
    public const ESTADO_EN_PROGRESO = 'en_progreso';
    public const ESTADO_CERRADO     = 'cerrado';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $nombre = null;

    #[Gedmo\Slug(fields: ['nombre'])]
    #[ORM\Column(length: 180, unique: true)]
    private ?string $slug = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $descripcion = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $fechaInicio = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $fechaCierre = null;

    #[ORM\Column(length: 20)]
    private string $estado = self::ESTADO_EN_PROGRESO;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?SystemUser $creadoPor = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $creadoEn = null;

    #[ORM\OneToMany(mappedBy: 'levantamiento', targetEntity: LevantamientoUbicacion::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['id' => 'ASC'])]
    private Collection $ubicaciones;

    public function __construct()
    {
        $this->ubicaciones = new ArrayCollection();
        $this->creadoEn    = new \DateTime();
    }

    public function getId(): ?int { return $this->id; }

    public function getNombre(): ?string { return $this->nombre; }

    public function setNombre(string $nombre): static
    {
        $this->nombre = $nombre;
        return $this;
    }

    public function getSlug(): ?string { return $this->slug; }

    public function getDescripcion(): ?string { return $this->descripcion; }

    public function setDescripcion(?string $descripcion): static
    {
        $this->descripcion = $descripcion;
        return $this;
    }

    public function getFechaInicio(): ?\DateTimeInterface { return $this->fechaInicio; }

    public function setFechaInicio(\DateTimeInterface $fechaInicio): static
    {
        $this->fechaInicio = $fechaInicio;
        return $this;
    }

    public function getFechaCierre(): ?\DateTimeInterface { return $this->fechaCierre; }

    public function setFechaCierre(?\DateTimeInterface $fechaCierre): static
    {
        $this->fechaCierre = $fechaCierre;
        return $this;
    }

    public function getEstado(): string { return $this->estado; }

    public function setEstado(string $estado): static
    {
        $this->estado = $estado;
        return $this;
    }

    public function isEnProgreso(): bool { return $this->estado === self::ESTADO_EN_PROGRESO; }

    public function isCerrado(): bool { return $this->estado === self::ESTADO_CERRADO; }

    public function getCreadoPor(): ?SystemUser { return $this->creadoPor; }

    public function setCreadoPor(?SystemUser $creadoPor): static
    {
        $this->creadoPor = $creadoPor;
        return $this;
    }

    public function getCreadoEn(): ?\DateTimeInterface { return $this->creadoEn; }

    /** @return Collection<int, LevantamientoUbicacion> */
    public function getUbicaciones(): Collection { return $this->ubicaciones; }

    public function addUbicacion(LevantamientoUbicacion $ubicacion): static
    {
        if (!$this->ubicaciones->contains($ubicacion)) {
            $this->ubicaciones->add($ubicacion);
            $ubicacion->setLevantamiento($this);
        }
        return $this;
    }

    public function getTotalUbicaciones(): int
    {
        return $this->ubicaciones->count();
    }

    public function getUbicacionesCerradas(): int
    {
        return $this->ubicaciones->filter(
            fn(LevantamientoUbicacion $u) => $u->isCerrada()
        )->count();
    }

    public function getPorcentajeAvance(): int
    {
        $total = $this->getTotalUbicaciones();
        if ($total === 0) {
            return 0;
        }
        return (int) round(($this->getUbicacionesCerradas() / $total) * 100);
    }
}
