<?php

namespace App\Entity;

use App\Repository\SistemaOperativoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\Entity(repositoryClass: SistemaOperativoRepository::class)]
class SistemaOperativo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $nombre = null;

    #[Gedmo\Slug(fields: ['nombre'])]
    #[ORM\Column(length: 128, unique: true)]
    private ?string $slug = null;

    #[ORM\Column]
    private ?bool $activo = true;

    /**
     * @var Collection<int, VersionSO>
     */
    #[ORM\OneToMany(targetEntity: VersionSO::class, mappedBy: 'sistemaOperativo', cascade: ['persist'], orphanRemoval: true)]
    #[ORM\OrderBy(['nombre' => 'ASC'])]
    private Collection $versiones;

    public function __construct()
    {
        $this->versiones = new ArrayCollection();
    }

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

    public function getSlug(): ?string
    {
        return $this->slug;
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

    /**
     * @return Collection<int, VersionSO>
     */
    public function getVersiones(): Collection
    {
        return $this->versiones;
    }

    public function addVersion(VersionSO $version): static
    {
        if (!$this->versiones->contains($version)) {
            $this->versiones->add($version);
            $version->setSistemaOperativo($this);
        }

        return $this;
    }

    public function removeVersion(VersionSO $version): static
    {
        if ($this->versiones->removeElement($version)) {
            if ($version->getSistemaOperativo() === $this) {
                $version->setSistemaOperativo(null);
            }
        }

        return $this;
    }

    public function __toString(): string
    {
        return $this->nombre ?? '';
    }
}
