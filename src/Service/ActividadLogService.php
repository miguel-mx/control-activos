<?php

namespace App\Service;

use App\Entity\ActividadLog;
use App\Entity\SystemUser;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RequestStack;

class ActividadLogService
{
    public function __construct(
        private EntityManagerInterface $em,
        private Security $security,
        private RequestStack $requestStack,
    ) {}

    public function log(
        string $accion,
        string $entidad,
        string $descripcion,
        ?int $entidadId = null,
        ?string $entidadSlug = null,
    ): void {
        $entry = new ActividadLog();
        $entry->setAccion($accion);
        $entry->setEntidad($entidad);
        $entry->setDescripcion($descripcion);
        $entry->setEntidadId($entidadId);
        $entry->setEntidadSlug($entidadSlug);

        /** @var SystemUser|null $user */
        $user = $this->security->getUser();
        if ($user instanceof SystemUser) {
            $entry->setUsuario($user);
        }

        $request = $this->requestStack->getCurrentRequest();
        if ($request !== null) {
            $entry->setIp($request->getClientIp());
        }

        $this->em->persist($entry);
        $this->em->flush();
    }
}
