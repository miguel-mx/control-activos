<?php

namespace App\Entity;

use App\Enum\TecnologiaImpresora;
use App\Repository\PrinterDetailRepository;
use App\Entity\Asset;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PrinterDetailRepository::class)]
class PrinterDetail
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(inversedBy: 'printerDetail', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(name: 'asset_id', nullable: false)]
    private ?Asset $asset = null;

    #[ORM\Column(enumType: TecnologiaImpresora::class, nullable: true)]
    private ?TecnologiaImpresora $tecnologia = null;

    #[ORM\Column]
    private bool $esColor = false;

    #[ORM\Column]
    private bool $duplex = false;

    #[ORM\Column]
    private bool $redEnabled = false;

    #[ORM\Column]
    private bool $wifiEnabled = false;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $modeloCartucho = null;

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

    public function getTecnologia(): ?TecnologiaImpresora
    {
        return $this->tecnologia;
    }

    public function setTecnologia(?TecnologiaImpresora $tecnologia): static
    {
        $this->tecnologia = $tecnologia;

        return $this;
    }

    public function isEsColor(): bool
    {
        return $this->esColor;
    }

    public function setEsColor(bool $esColor): static
    {
        $this->esColor = $esColor;

        return $this;
    }

    public function isDuplex(): bool
    {
        return $this->duplex;
    }

    public function setDuplex(bool $duplex): static
    {
        $this->duplex = $duplex;

        return $this;
    }

    public function isRedEnabled(): bool
    {
        return $this->redEnabled;
    }

    public function setRedEnabled(bool $redEnabled): static
    {
        $this->redEnabled = $redEnabled;

        return $this;
    }

    public function isWifiEnabled(): bool
    {
        return $this->wifiEnabled;
    }

    public function setWifiEnabled(bool $wifiEnabled): static
    {
        $this->wifiEnabled = $wifiEnabled;

        return $this;
    }

    public function getModeloCartucho(): ?string
    {
        return $this->modeloCartucho;
    }

    public function setModeloCartucho(?string $modeloCartucho): static
    {
        $this->modeloCartucho = $modeloCartucho;

        return $this;
    }
}
