<?php
namespace App\Entity;

use App\Enum\CategoriaActivo;
use App\Repository\TipoEquipoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\Entity(repositoryClass: TipoEquipoRepository::class)]
class TipoEquipo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 45)]
    private ?string $nombre = null;

    #[Gedmo\Slug(fields: ['nombre'])]
    #[ORM\Column(length: 128, unique: true)]
    private ?string $slug = null;

    #[ORM\Column]
    private ?bool $activo = true;

    #[ORM\Column(enumType: CategoriaActivo::class, nullable: true)]
    private ?CategoriaActivo $categoriaActivo = null;

    /**
     * @var Collection<int, Asset>
     */
    #[ORM\OneToMany(targetEntity: Asset::class, mappedBy: 'tipoEquipo')]
    private Collection $assets;

    public function __construct()
    {
        $this->assets = new ArrayCollection();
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

    public function getCategoriaActivo(): ?CategoriaActivo
    {
        return $this->categoriaActivo;
    }

    public function setCategoriaActivo(?CategoriaActivo $categoriaActivo): static
    {
        $this->categoriaActivo = $categoriaActivo;
        return $this;
    }

    public function getAssets(): Collection
    {
        return $this->assets;
    }

    public function addAsset(Asset $asset): static
    {
        if (!$this->assets->contains($asset)) {
            $this->assets->add($asset);
            $asset->setTipoEquipo($this);
        }
        return $this;
    }

    public function removeAsset(Asset $asset): static
    {
        if ($this->assets->removeElement($asset)) {
            if ($asset->getTipoEquipo() === $this) {
                $asset->setTipoEquipo(null);
            }
        }
        return $this;
    }
}
