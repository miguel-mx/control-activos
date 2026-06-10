<?php

namespace App\Entity;

use App\Repository\VersionSORepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VersionSORepository::class)]
class VersionSO
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $nombre = null;

    #[ORM\Column]
    private ?bool $activo = true;

    #[ORM\ManyToOne(inversedBy: 'versiones')]
    #[ORM\JoinColumn(nullable: false)]
    private ?SistemaOperativo $sistemaOperativo = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): static
    {
        $this->nombre = $nombre;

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

    public function getSistemaOperativo(): ?SistemaOperativo
    {
        return $this->sistemaOperativo;
    }

    public function setSistemaOperativo(?SistemaOperativo $sistemaOperativo): static
    {
        $this->sistemaOperativo = $sistemaOperativo;

        return $this;
    }

    public function __toString(): string
    {
        return $this->nombre ?? '';
    }
}
