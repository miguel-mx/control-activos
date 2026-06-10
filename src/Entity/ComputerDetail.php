<?php

namespace App\Entity;

use App\Enum\FactorFormatoPC;
use App\Enum\TipoDisco;
use App\Repository\ComputerDetailRepository;
use App\Entity\Asset;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ComputerDetailRepository::class)]
class ComputerDetail
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(inversedBy: 'computerDetail', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(name: 'asset_id', nullable: false)]
    private ?Asset $asset = null;

    #[ORM\ManyToOne]
    private ?ModeloProcesador $procesador = null;

    #[ORM\Column(nullable: true)]
    private ?int $nucleosCpu = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 4, scale: 2, nullable: true)]
    private ?string $frecuenciaCpuGhz = null;

    #[ORM\Column(nullable: true)]
    private ?int $ramGb = null;

    #[ORM\Column(nullable: true)]
    private ?int $discoCapacidadGb = null;

    #[ORM\Column(enumType: TipoDisco::class, nullable: true)]
    private ?TipoDisco $tipoDisco = null;

    #[ORM\ManyToOne]
    private ?SistemaOperativo $sistemaOperativo = null;

    #[ORM\ManyToOne]
    private ?VersionSO $versionSO = null;

    #[ORM\Column(enumType: FactorFormatoPC::class, nullable: true)]
    private ?FactorFormatoPC $factorFormato = null;

    #[ORM\Column(length: 17, nullable: true)]
    private ?string $direccionMac = null;

    #[ORM\Column(length: 45, nullable: true)]
    private ?string $ip = null;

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

    public function getNucleosCpu(): ?int
    {
        return $this->nucleosCpu;
    }

    public function setNucleosCpu(?int $nucleosCpu): static
    {
        $this->nucleosCpu = $nucleosCpu;

        return $this;
    }

    public function getFrecuenciaCpuGhz(): ?string
    {
        return $this->frecuenciaCpuGhz;
    }

    public function setFrecuenciaCpuGhz(?string $frecuenciaCpuGhz): static
    {
        $this->frecuenciaCpuGhz = $frecuenciaCpuGhz;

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

    public function getDiscoCapacidadGb(): ?int
    {
        return $this->discoCapacidadGb;
    }

    public function setDiscoCapacidadGb(?int $discoCapacidadGb): static
    {
        $this->discoCapacidadGb = $discoCapacidadGb;

        return $this;
    }

    public function getTipoDisco(): ?TipoDisco
    {
        return $this->tipoDisco;
    }

    public function setTipoDisco(?TipoDisco $tipoDisco): static
    {
        $this->tipoDisco = $tipoDisco;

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

    public function getFactorFormato(): ?FactorFormatoPC
    {
        return $this->factorFormato;
    }

    public function setFactorFormato(?FactorFormatoPC $factorFormato): static
    {
        $this->factorFormato = $factorFormato;

        return $this;
    }

    public function getDireccionMac(): ?string
    {
        return $this->direccionMac;
    }

    public function setDireccionMac(?string $direccionMac): static
    {
        $this->direccionMac = $direccionMac;

        return $this;
    }

    public function getIp(): ?string
    {
        return $this->ip;
    }

    public function setIp(?string $ip): static
    {
        $this->ip = $ip;

        return $this;
    }
}
