<?php

namespace App\Entity;

use App\Repository\LevantamientoEscaneoRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LevantamientoEscaneoRepository::class)]
#[ORM\Table(name: 'levantamiento_escaneo')]
class LevantamientoEscaneo
{
    public const TIPO_VERIFICADO   = 'verificado';
    public const TIPO_NO_PERTENECE = 'no_pertenece';
    public const TIPO_NUEVO        = 'nuevo';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'escaneos')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?LevantamientoUbicacion $levantamientoUbicacion = null;

    #[ORM\ManyToOne]
    private ?Asset $asset = null;

    #[ORM\Column(length: 45)]
    private ?string $numeroInventario = null;

    #[ORM\Column(length: 20)]
    private string $tipo = self::TIPO_VERIFICADO;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $registradoEn = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?SystemUser $registradoPor = null;

    public function getId(): ?int { return $this->id; }

    public function getLevantamientoUbicacion(): ?LevantamientoUbicacion { return $this->levantamientoUbicacion; }

    public function setLevantamientoUbicacion(?LevantamientoUbicacion $u): static
    {
        $this->levantamientoUbicacion = $u;
        return $this;
    }

    public function getAsset(): ?Asset { return $this->asset; }

    public function setAsset(?Asset $asset): static
    {
        $this->asset = $asset;
        return $this;
    }

    public function getNumeroInventario(): ?string { return $this->numeroInventario; }

    public function setNumeroInventario(string $numeroInventario): static
    {
        $this->numeroInventario = $numeroInventario;
        return $this;
    }

    public function getTipo(): string { return $this->tipo; }

    public function setTipo(string $tipo): static
    {
        $this->tipo = $tipo;
        return $this;
    }

    public function getRegistradoEn(): ?\DateTimeInterface { return $this->registradoEn; }

    public function setRegistradoEn(\DateTimeInterface $registradoEn): static
    {
        $this->registradoEn = $registradoEn;
        return $this;
    }

    public function getRegistradoPor(): ?SystemUser { return $this->registradoPor; }

    public function setRegistradoPor(?SystemUser $registradoPor): static
    {
        $this->registradoPor = $registradoPor;
        return $this;
    }
}
