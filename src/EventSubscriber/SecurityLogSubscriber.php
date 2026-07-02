<?php

namespace App\EventSubscriber;

use App\Entity\ActividadLog;
use App\Entity\SystemUser;
use App\Repository\ActividadLogRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

class SecurityLogSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private EntityManagerInterface $em,
        private RequestStack $requestStack,
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [
            LoginSuccessEvent::class => 'onLoginSuccess',
        ];
    }

    public function onLoginSuccess(LoginSuccessEvent $event): void
    {
        $user = $event->getAuthenticatedToken()->getUser();
        if (!$user instanceof SystemUser) {
            return;
        }

        $entry = new ActividadLog();
        $entry->setAccion('login');
        $entry->setEntidad('SystemUser');
        $entry->setDescripcion('Inicio de sesión: ' . $user->getNombre() . ' ' . $user->getApellidos());
        $entry->setEntidadId($user->getId());
        $entry->setUsuario($user);

        $request = $this->requestStack->getCurrentRequest();
        if ($request !== null) {
            $entry->setIp($request->getClientIp());
        }

        $this->em->persist($entry);
        $this->em->flush();
    }
}
