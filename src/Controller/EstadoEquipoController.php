<?php
namespace App\Controller;

use App\Entity\EstadoEquipo;
use App\Form\EstadoEquipoType;
use App\Repository\EstadoEquipoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/estado/equipo')]
final class EstadoEquipoController extends AbstractController
{
    #[Route(name: 'app_estado_equipo_index', methods: ['GET'])]
    public function index(Request $request, EstadoEquipoRepository $estadoEquipoRepository): Response
    {
        $q    = trim($request->query->getString('q', ''));
        $page = max(1, $request->query->getInt('page', 1));

        $result = $estadoEquipoRepository->search($q, $page);

        return $this->render('estado_equipo/index.html.twig', [
            'estado_equipos' => $result['items'],
            'assetCounts'    => $result['assetCounts'],
            'total'          => $result['total'],
            'page'           => $result['page'],
            'totalPages'     => $result['totalPages'],
            'perPage'        => $result['perPage'],
            'q'              => $q,
        ]);
    }

    #[Route('/new', name: 'app_estado_equipo_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $estadoEquipo = new EstadoEquipo();
        $form = $this->createForm(EstadoEquipoType::class, $estadoEquipo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $entityManager->persist($estadoEquipo);
                $entityManager->flush();
                $this->addFlash('success', 'Estado creado correctamente.');
                return $this->redirectToRoute('app_estado_equipo_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Exception) {
                $this->addFlash('error', 'No se pudo guardar el estado. Inténtalo de nuevo.');
            }
        }

        return $this->render('estado_equipo/new.html.twig', [
            'estado_equipo' => $estadoEquipo,
            'form' => $form,
        ]);
    }

    #[Route('/{slug}', name: 'app_estado_equipo_show', methods: ['GET'])]
    public function show(#[MapEntity(mapping: ['slug' => 'slug'])] EstadoEquipo $estadoEquipo): Response
    {
        return $this->render('estado_equipo/show.html.twig', [
            'estado_equipo' => $estadoEquipo,
        ]);
    }

    #[Route('/{slug}/edit', name: 'app_estado_equipo_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, #[MapEntity(mapping: ['slug' => 'slug'])] EstadoEquipo $estadoEquipo, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(EstadoEquipoType::class, $estadoEquipo, ['is_edit' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $entityManager->flush();
                $this->addFlash('success', 'Estado actualizado correctamente.');
                return $this->redirectToRoute('app_estado_equipo_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Exception) {
                $this->addFlash('error', 'No se pudo guardar el estado. Inténtalo de nuevo.');
            }
        }

        return $this->render('estado_equipo/edit.html.twig', [
            'estado_equipo' => $estadoEquipo,
            'form' => $form,
        ]);
    }

    #[Route('/{slug}', name: 'app_estado_equipo_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, #[MapEntity(mapping: ['slug' => 'slug'])] EstadoEquipo $estadoEquipo, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$estadoEquipo->getId(), $request->getPayload()->getString('_token'))) {
            try {
                $entityManager->remove($estadoEquipo);
                $entityManager->flush();
                $this->addFlash('success', 'Estado eliminado correctamente.');
            } catch (\Exception) {
                $this->addFlash('error', 'No se puede eliminar el estado porque tiene activos asociados.');
            }
        } else {
            $this->addFlash('error', 'Acción no válida. Por favor, inténtalo de nuevo.');
        }
        return $this->redirectToRoute('app_estado_equipo_index', [], Response::HTTP_SEE_OTHER);
    }
}
