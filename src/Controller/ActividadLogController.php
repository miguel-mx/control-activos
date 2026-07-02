<?php

namespace App\Controller;

use App\Entity\ActividadLog;
use App\Repository\ActividadLogRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/actividad')]
#[IsGranted('ROLE_ADMIN')]
final class ActividadLogController extends AbstractController
{
    #[Route('', name: 'app_actividad_index', methods: ['GET'])]
    public function index(Request $request, ActividadLogRepository $repo): Response
    {
        $q       = trim($request->query->getString('q', ''));
        $page    = max(1, $request->query->getInt('page', 1));
        $accion  = $request->query->getString('accion', '');
        $entidad = $request->query->getString('entidad', '');

        $result = $repo->search($q, $page, $accion, $entidad);

        return $this->render('actividad/index.html.twig', [
            'logs'       => $result['items'],
            'total'      => $result['total'],
            'page'       => $result['page'],
            'totalPages' => $result['totalPages'],
            'perPage'    => $result['perPage'],
            'q'          => $q,
            'filterAccion'  => $accion,
            'filterEntidad' => $entidad,
            'acciones'   => [
                ActividadLog::ACCION_LOGIN,
                ActividadLog::ACCION_CREAR,
                ActividadLog::ACCION_EDITAR,
                ActividadLog::ACCION_ELIMINAR,
                ActividadLog::ACCION_ASIGNAR,
                ActividadLog::ACCION_ABRIR,
                ActividadLog::ACCION_CERRAR,
            ],
            'entidades' => ['Asset', 'Persona', 'Mantenimiento', 'Levantamiento', 'AsignacionHistorial'],
        ]);
    }
}
