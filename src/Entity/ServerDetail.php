<?php

namespace App\Entity;

use App\Enum\FactorFormatoServidor;
use App\Repository\ServerDetailRepository;
use App\Entity\Asset;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ServerDetailRepository::class)]
class ServerDetail
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(inversedBy: 'serverDetail', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(name: 'asset_id', nullable: false)]
    private ?Asset $asset = null;

    #[ORM\ManyToOne]
    private ?ModeloProcesador $procesador = null;

    #[ORM\Column(nullable: true)]
    private ?int $cantidadProcesadores = null;

    #[ORM\Column(nullable: true)]
    private ?int $nucleosPorProcesador = null;

    #[ORM\Column(nullable: true)]
    private ?int $ramGb = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $configuracionDisco = null;

    #[ORM\Column(nullable: true)]
    private ?int $capacidadTotalDiscoGb = null;

    #[ORM\Column(enumType: FactorFormatoServidor::class, nullable: true)]
    private ?FactorFormatoServidor $factorFormato = null;

    #[ORM\Column(nullable: true)]
    private ?int $unidadesRack = null;

    #[ORM\ManyToOne]
    private ?SistemaOperativo $sistemaOperativo = null;

    #[ORM\ManyToOne]
    private ?VersionSO $versionSO = null;

    #[ORM\Column(length: 45, nullable: true)]
    private ?string $ip = null;

    #[ORM\Column(length: 45, nullable: true)]
    private ?string $ipGestion = null;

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

    public function getCantidadProcesadores(): ?int
    {
        return $this->cantidadProcesadores;
    }

    public function setCantidadProcesadores(?int $cantidadProcesadores): static
    {
        $this->cantidadProcesadores = $cantidadProcesadores;

        return $this;
    }

    public function getNucleosPorProcesador(): ?int
    {
        return $this->nucleosPorProcesador;
    }

    public function setNucleosPorProcesador(?int $nucleosPorProcesador): static
    {
        $this->nucleosPorProcesador = $nucleosPorProcesador;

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

    public function getConfiguracionDisco(): ?string
    {
        return $this->configuracionDisco;
    }

    public function setConfiguracionDisco(?string $configuracionDisco): static
    {
        $this->configuracionDisco = $configuracionDisco;

        return $this;
    }

    public function getCapacidadTotalDiscoGb(): ?int
    {
        return $this->capacidadTotalDiscoGb;
    }

    public function setCapacidadTotalDiscoGb(?int $capacidadTotalDiscoGb): static
    {
        $this->capacidadTotalDiscoGb = $capacidadTotalDiscoGb;

        return $this;
    }

    public function getFactorFormato(): ?FactorFormatoServidor
    {
        return $this->factorFormato;
    }

    public function setFactorFormato(?FactorFormatoServidor $factorFormato): static
    {
        $this->factorFormato = $factorFormato;

        return $this;
    }

    public function getUnidadesRack(): ?int
    {
        return $this->unidadesRack;
    }

    public function setUnidadesRack(?int $unidadesRack): static
    {
        $this->unidadesRack = $unidadesRack;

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

    public function getIp(): ?string
    {
        return $this->ip;
    }

    public function setIp(?string $ip): static
    {
        $this->ip = $ip;

        return $this;
    }

    public function getIpGestion(): ?string
    {
        return $this->ipGestion;
    }

    public function setIpGestion(?string $ipGestion): static
    {
        $this->ipGestion = $ipGestion;

        return $this;
    }
}
