<?php
namespace App\Controller;

use App\Entity\TipoEquipo;
use App\Form\TipoEquipoType;
use App\Repository\TipoEquipoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/tipo/equipo')]
final class TipoEquipoController extends AbstractController
{
    #[Route(name: 'app_tipo_equipo_index', methods: ['GET'])]
    public function index(Request $request, TipoEquipoRepository $tipoEquipoRepository): Response
    {
        $q    = trim($request->query->getString('q', ''));
        $page = max(1, $request->query->getInt('page', 1));

        $result = $tipoEquipoRepository->search($q, $page);

        return $this->render('tipo_equipo/index.html.twig', [
            'tipo_equipos' => $result['items'],
            'assetCounts'  => $result['assetCounts'],
            'total'        => $result['total'],
            'page'         => $result['page'],
            'totalPages'   => $result['totalPages'],
            'perPage'      => $result['perPage'],
            'q'            => $q,
        ]);
    }

    #[Route('/new', name: 'app_tipo_equipo_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $tipoEquipo = new TipoEquipo();
        $form = $this->createForm(TipoEquipoType::class, $tipoEquipo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $entityManager->persist($tipoEquipo);
                $entityManager->flush();
                $this->addFlash('success', 'Tipo de equipo creado correctamente.');
                return $this->redirectToRoute('app_tipo_equipo_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Exception) {
                $this->addFlash('error', 'No se pudo guardar el tipo de equipo. Inténtalo de nuevo.');
            }
        }

        return $this->render('tipo_equipo/new.html.twig', [
            'tipo_equipo' => $tipoEquipo,
            'form' => $form,
        ]);
    }

    #[Route('/{slug}', name: 'app_tipo_equipo_show', methods: ['GET'])]
    public function show(#[MapEntity(mapping: ['slug' => 'slug'])] TipoEquipo $tipoEquipo): Response
    {
        return $this->render('tipo_equipo/show.html.twig', [
            'tipo_equipo' => $tipoEquipo,
        ]);
    }

    #[Route('/{slug}/edit', name: 'app_tipo_equipo_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, #[MapEntity(mapping: ['slug' => 'slug'])] TipoEquipo $tipoEquipo, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TipoEquipoType::class, $tipoEquipo, ['is_edit' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $entityManager->flush();
                $this->addFlash('success', 'Tipo de equipo actualizado correctamente.');
                return $this->redirectToRoute('app_tipo_equipo_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Exception) {
                $this->addFlash('error', 'No se pudo guardar el tipo de equipo. Inténtalo de nuevo.');
            }
        }

        return $this->render('tipo_equipo/edit.html.twig', [
            'tipo_equipo' => $tipoEquipo,
            'form' => $form,
        ]);
    }

    #[Route('/{slug}', name: 'app_tipo_equipo_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, #[MapEntity(mapping: ['slug' => 'slug'])] TipoEquipo $tipoEquipo, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$tipoEquipo->getId(), $request->getPayload()->getString('_token'))) {
            try {
                $entityManager->remove($tipoEquipo);
                $entityManager->flush();
                $this->addFlash('success', 'Tipo de equipo eliminado correctamente.');
            } catch (\Exception) {
                $this->addFlash('error', 'No se puede eliminar el tipo de equipo porque tiene activos asociados.');
            }
        } else {
            $this->addFlash('error', 'Acción no válida. Por favor, inténtalo de nuevo.');
        }
        return $this->redirectToRoute('app_tipo_equipo_index', [], Response::HTTP_SEE_OTHER);
    }
}
