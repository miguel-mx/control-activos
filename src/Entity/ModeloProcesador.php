<?php

namespace App\Entity;

use App\Enum\CategoriaProcesador;
use App\Enum\FabricanteProcesador;
use App\Repository\ModeloProcesadorRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ModeloProcesadorRepository::class)]
class ModeloProcesador
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nombre = null;

    #[ORM\Column(enumType: FabricanteProcesador::class)]
    private ?FabricanteProcesador $fabricante = null;

    #[ORM\Column(enumType: CategoriaProcesador::class)]
    private ?CategoriaProcesador $categoria = null;

    #[ORM\Column]
    private ?bool $activo = true;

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

    public function getFabricante(): ?FabricanteProcesador
    {
        return $this->fabricante;
    }

    public function setFabricante(FabricanteProcesador $fabricante): static
    {
        $this->fabricante = $fabricante;

        return $this;
    }

    public function getCategoria(): ?CategoriaProcesador
    {
        return $this->categoria;
    }

    public function setCategoria(CategoriaProcesador $categoria): static
    {
        $this->categoria = $categoria;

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

    public function __toString(): string
    {
        return sprintf('%s %s', $this->fabricante?->label(), $this->nombre);
    }
}
