<?php

namespace App\Service;

use App\Entity\Asset;
use App\Entity\AsignacionHistorial;
use App\Entity\Location;
use App\Entity\SystemUser;
use App\Repository\AsignacionHistorialRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class AsignacionHistorialService
{
    public function __construct(
        private EntityManagerInterface $em,
        private AsignacionHistorialRepository $repo,
        private Security $security,
        private MailerInterface $mailer,
        private string $mailerFrom = 'swmail@matmor.unam.mx',
    ) {}

    public function registrarAsignacionInicial(Asset $asset): void
    {
        if ($asset->getPersona() === null && $asset->getLocation() === null) {
            return;
        }

        $historial = $this->crearEntrada($asset, new \DateTime());
        $this->em->persist($historial);
    }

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
            $entrada = $this->crearEntrada($asset, $ahora, $notas);
            $this->em->persist($entrada);
            $this->enviarNotificacion($asset, $entrada, $anterior['location']);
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

        /** @var SystemUser|null $user */
        $user = $this->security->getUser();
        if ($user instanceof SystemUser) {
            $h->setRegistradoPor($user);
        }

        return $h;
    }

    private function enviarNotificacion(Asset $asset, AsignacionHistorial $h, ?Location $locationAnterior = null): void
    {
        $persona   = $h->getPersona();
        $location  = $h->getLocation();
        $registrador = $h->getRegistradoPor();

        $personaNombre = $persona
            ? $persona->getNombre() . ' ' . $persona->getApellidos()
            : 'Sin encargado';

        $locationNombre = $location ? $location->getNombre() : 'Sin ubicación';

        $registradorNombre = $registrador
            ? $registrador->getNombre() . ' ' . $registrador->getApellidos()
            : 'Sistema';

        $assetLabel = $asset->getNumeroInventario()
            ?? ($asset->getMarca()?->getNombre() . ' ' . $asset->getModelo());

        $subject = sprintf('Nueva asignación: %s → %s', $assetLabel, $personaNombre);

        $marcaModelo = trim(($asset->getMarca()?->getNombre() ?? '') . ' ' . ($asset->getModelo() ?? '')) ?: '—';

        $body = sprintf(
            "<p>Se registró una nueva asignación en el sistema de inventario.</p>" .
            "<table cellpadding='4' style='border-collapse:collapse;font-family:sans-serif;font-size:14px;'>" .
            "<tr><td><strong>Tipo</strong></td><td>%s</td></tr>" .
            "<tr><td><strong>Marca / Modelo</strong></td><td>%s</td></tr>" .
            "<tr><td><strong>N° inventario</strong></td><td>%s</td></tr>" .
            "<tr><td><strong>N° serie</strong></td><td>%s</td></tr>" .
            "<tr><td><strong>Encargado</strong></td><td>%s</td></tr>" .
            "<tr><td><strong>Ubicación nueva</strong></td><td>%s</td></tr>" .
            "%s" .
            "%s" .
            "<tr><td><strong>Registrado por</strong></td><td>%s</td></tr>" .
            "<tr><td><strong>Fecha</strong></td><td>%s</td></tr>" .
            "</table>",
            htmlspecialchars($asset->getTipoEquipo()?->getNombre() ?? '—'),
            htmlspecialchars($marcaModelo),
            htmlspecialchars($asset->getNumeroInventario() ?? '—'),
            htmlspecialchars($asset->getNumeroSerie() ?? '—'),
            htmlspecialchars($personaNombre),
            htmlspecialchars($locationNombre),
            $locationAnterior
                ? sprintf('<tr><td><strong>Ubicación anterior</strong></td><td>%s</td></tr>', htmlspecialchars($locationAnterior->getNombre()))
                : '',
            $h->getNotas()
                ? sprintf('<tr><td><strong>Notas</strong></td><td>%s</td></tr>', htmlspecialchars($h->getNotas()))
                : '',
            htmlspecialchars($registradorNombre),
            $h->getFechaInicio()->format('d/m/Y H:i'),
        );

        try {
            $email = (new Email())
                ->from($this->mailerFrom)
                ->to('miguel@matmor.unam.mx')
                ->subject($subject)
                ->html($body);

            $this->mailer->send($email);
        } catch (\Exception) {
            // Mail failure is non-fatal — assignment was saved, notification silently skipped
        }
    }
}
