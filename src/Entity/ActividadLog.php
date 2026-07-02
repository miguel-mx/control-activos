<?php

namespace App\Entity;

use App\Repository\ActividadLogRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ActividadLogRepository::class)]
#[ORM\Table(name: 'actividad_log')]
#[ORM\Index(columns: ['fecha'], name: 'idx_actividad_fecha')]
class ActividadLog
{
    public const ACCION_CREAR    = 'crear';
    public const ACCION_EDITAR   = 'editar';
    public const ACCION_ELIMINAR = 'eliminar';
    public const ACCION_ASIGNAR  = 'asignar';
    public const ACCION_CERRAR   = 'cerrar';
    public const ACCION_ABRIR    = 'abrir';
    public const ACCION_LOGIN    = 'login';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?SystemUser $usuario = null;

    #[ORM\Column(length: 30)]
    private string $accion = '';

    #[ORM\Column(length: 60)]
    private string $entidad = '';

    #[ORM\Column(nullable: true)]
    private ?int $entidadId = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $entidadSlug = null;

    #[ORM\Column(length: 255)]
    private string $descripcion = '';

    #[ORM\Column(length: 45, nullable: true)]
    private ?string $ip = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private \DateTimeInterface $fecha;

    public function __construct()
    {
        $this->fecha = new \DateTime();
    }

    public function getId(): ?int { return $this->id; }
    public function getUsuario(): ?SystemUser { return $this->usuario; }
    public function setUsuario(?SystemUser $usuario): static { $this->usuario = $usuario; return $this; }
    public function getAccion(): string { return $this->accion; }
    public function setAccion(string $accion): static { $this->accion = $accion; return $this; }
    public function getEntidad(): string { return $this->entidad; }
    public function setEntidad(string $entidad): static { $this->entidad = $entidad; return $this; }
    public function getEntidadId(): ?int { return $this->entidadId; }
    public function setEntidadId(?int $entidadId): static { $this->entidadId = $entidadId; return $this; }
    public function getEntidadSlug(): ?string { return $this->entidadSlug; }
    public function setEntidadSlug(?string $entidadSlug): static { $this->entidadSlug = $entidadSlug; return $this; }
    public function getDescripcion(): string { return $this->descripcion; }
    public function setDescripcion(string $descripcion): static { $this->descripcion = $descripcion; return $this; }
    public function getIp(): ?string { return $this->ip; }
    public function setIp(?string $ip): static { $this->ip = $ip; return $this; }
    public function getFecha(): \DateTimeInterface { return $this->fecha; }
    public function setFecha(\DateTimeInterface $fecha): static { $this->fecha = $fecha; return $this; }
}
