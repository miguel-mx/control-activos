<?php
namespace App\Controller;

use App\Repository\EquipamentRepository;
use App\Repository\PersonaRepository;
use App\Repository\LocationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route(path: '/login', name: 'app_login')]
    public function login(
        AuthenticationUtils $authenticationUtils,
        EquipamentRepository $equipamentRepository,
        PersonaRepository $personaRepository,
        LocationRepository $locationRepository,
    ): Response {
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username'     => $lastUsername,
            'error'             => $error,
            'total_equipos'     => $equipamentRepository->count(['activo' => true]),
            'total_personas'    => $personaRepository->count(['activo' => true]),
            'total_ubicaciones' => $locationRepository->count(['activo' => true]),
        ]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }
}
