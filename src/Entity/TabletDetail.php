<?php

namespace App\Entity;

use App\Repository\TabletDetailRepository;
use App\Entity\Asset;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TabletDetailRepository::class)]
class TabletDetail
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(inversedBy: 'tabletDetail', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(name: 'asset_id', nullable: false)]
    private ?Asset $asset = null;

    #[ORM\ManyToOne]
    private ?ModeloProcesador $procesador = null;

    #[ORM\Column(nullable: true)]
    private ?int $ramGb = null;

    #[ORM\Column(nullable: true)]
    private ?int $almacenamientoGb = null;

    #[ORM\ManyToOne]
    private ?SistemaOperativo $sistemaOperativo = null;

    #[ORM\ManyToOne]
    private ?VersionSO $versionSO = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 4, scale: 1, nullable: true)]
    private ?string $tamanoPantallaInches = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAsset(): ?Asset
    {
        return $this->asset;
    }

    public function setAsset(?Asset $asset): static
    {
        $this->asset = $asset;

        return $this;
    }

    public function getProcesador(): ?ModeloProcesador
    {
        return $this->procesador;
    }

    public function setProcesador(?ModeloProcesador $procesador): static
    {
        $this->procesador = $procesador;

        return $this;
    }

    public function getRamGb(): ?int
    {
        return $this->ramGb;
    }

    public function setRamGb(?int $ramGb): static
    {
        $this->ramGb = $ramGb;

        return $this;
    }

    public function getAlmacenamientoGb(): ?int
    {
        return $this->almacenamientoGb;
    }

    public function setAlmacenamientoGb(?int $almacenamientoGb): static
    {
        $this->almacenamientoGb = $almacenamientoGb;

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

    public function getVersionSO(): ?VersionSO
    {
        return $this->versionSO;
    }

    public function setVersionSO(?VersionSO $versionSO): static
    {
        $this->versionSO = $versionSO;

        return $this;
    }

    public function getTamanoPantallaInches(): ?string
    {
        return $this->tamanoPantallaInches;
    }

    public function setTamanoPantallaInches(?string $tamanoPantallaInches): static
    {
        $this->tamanoPantallaInches = $tamanoPantallaInches;

        return $this;
    }
}
