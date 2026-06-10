<?php

namespace App\Service;

use App\Entity\Asset;
use App\Entity\AsignacionHistorial;
use App\Entity\Location;
use App\Entity\Persona;
use App\Entity\TipoPersona;
use App\Repository\AsignacionHistorialRepository;
use Doctrine\ORM\EntityManagerInterface;

class AsignacionHistorialService
{
    public function __construct(
        private EntityManagerInterface $em,
        private AsignacionHistorialRepository $repo,
    ) {}

    /**
     * Call before flushing on a new asset.
     * Records the initial assignment if persona or location is set.
     */
    public function registrarAsignacionInicial(Asset $asset): void
    {
        if ($asset->getPersona() === null && $asset->getLocation() === null) {
            return;
        }

        $historial = $this->crearEntrada($asset, new \DateTime());
        $this->em->persist($historial);
    }

    /**
     * Call before flushing on an edited asset.
     * $anterior holds the persona/location/tipoPersona values captured before the form was applied.
     */
    public function registrarCambioAsignacion(Asset $asset, array $anterior, ?string $notas = null): void
    {
        $personaNueva     = $asset->getPersona();
        $locationNueva    = $asset->getLocation();
        $tipoPersonaNueva = $asset->getTipoPersona();

        $sinCambio = $anterior['persona']     === $personaNueva
                  && $anterior['location']    === $locationNueva
                  && $anterior['tipoPersona'] === $tipoPersonaNueva;

        if ($sinCambio) {
            return;
        }

        $ahora   = new \DateTime();
        $vigente = $this->repo->findVigenteParaAsset($asset);
        if ($vigente !== null) {
            $vigente->setFechaFin($ahora);
        }

        if ($personaNueva !== null || $locationNueva !== null) {
            $this->em->persist($this->crearEntrada($asset, $ahora, $notas));
        }
    }

    private function crearEntrada(Asset $asset, \DateTimeInterface $inicio, ?string $notas = null): AsignacionHistorial
    {
        $h = new AsignacionHistorial();
        $h->setAsset($asset);
        $h->setPersona($asset->getPersona());
        $h->setLocation($asset->getLocation());
        $h->setTipoPersona($asset->getTipoPersona());
        $h->setFechaInicio($inicio);
        $h->setNotas($notas);
        return $h;
    }
}
