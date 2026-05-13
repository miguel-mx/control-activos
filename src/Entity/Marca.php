<?php
namespace App\Entity;
use App\Repository\MarcaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
#[ORM\Entity(repositoryClass: MarcaRepository::class)]
class Marca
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

    /**
     * @var Collection<int, Equipament>
     */
    #[ORM\OneToMany(targetEntity: Equipament::class, mappedBy: 'marca')]
    private Collection $equipaments;

    public function __construct()
    {
        $this->equipaments = new ArrayCollection();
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
     * @return Collection<int, Equipament>
     */
    public function getEquipaments(): Collection
    {
        return $this->equipaments;
    }

    public function addEquipament(Equipament $equipament): static
    {
        if (!$this->equipaments->contains($equipament)) {
            $this->equipaments->add($equipament);
            $equipament->setMarca($this);
        }

        return $this;
    }

    public function removeEquipament(Equipament $equipament): static
    {
        if ($this->equipaments->removeElement($equipament)) {
            // set the owning side to null (unless already changed)
            if ($equipament->getMarca() === $this) {
                $equipament->setMarca(null);
            }
        }

        return $this;
    }
}
