<?php
namespace App\Entity;

use App\Repository\PersonaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\Entity(repositoryClass: PersonaRepository::class)]
class Persona
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nombre = null;

    #[ORM\Column(length: 100)]
    private ?string $apellidos = null;

    #[Gedmo\Slug(fields: ['nombre', 'apellidos'])]
    #[ORM\Column(length: 128, unique: true)]
    private ?string $slug = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $cargo = null;

    #[ORM\Column]
    private ?bool $activo = true;

    #[ORM\ManyToOne(inversedBy: 'personas')]
    #[ORM\JoinColumn(nullable: false)]
    private ?TipoPersona $tipoPersona = null;

    /**
     * @var Collection<int, Equipament>
     */
    #[ORM\OneToMany(targetEntity: Equipament::class, mappedBy: 'persona')]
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

    public function getApellidos(): ?string
    {
        return $this->apellidos;
    }

    public function setApellidos(string $apellidos): static
    {
        $this->apellidos = $apellidos;
        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getCargo(): ?string
    {
        return $this->cargo;
    }

    public function setCargo(?string $cargo): static
    {
        $this->cargo = $cargo;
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

    public function getTipoPersona(): ?TipoPersona
    {
        return $this->tipoPersona;
    }

    public function setTipoPersona(?TipoPersona $tipoPersona): static
    {
        $this->tipoPersona = $tipoPersona;
        return $this;
    }

    public function getEquipaments(): Collection
    {
        return $this->equipaments;
    }

    public function addEquipament(Equipament $equipament): static
    {
        if (!$this->equipaments->contains($equipament)) {
            $this->equipaments->add($equipament);
            $equipament->setPersona($this);
        }
        return $this;
    }

    public function removeEquipament(Equipament $equipament): static
    {
        if ($this->equipaments->removeElement($equipament)) {
            if ($equipament->getPersona() === $this) {
                $equipament->setPersona(null);
            }
        }
        return $this;
    }
}
