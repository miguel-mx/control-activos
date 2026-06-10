<?php
namespace App\Controller;

use App\Entity\TipoMantenimiento;
use App\Form\TipoMantenimientoType;
use App\Repository\TipoMantenimientoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/tipo/mantenimiento')]
final class TipoMantenimientoController extends AbstractController
{
    #[Route(name: 'app_tipo_mantenimiento_index', methods: ['GET'])]
    public function index(Request $request, TipoMantenimientoRepository $tipoMantenimientoRepository): Response
    {
        $q    = trim($request->query->getString('q', ''));
        $page = max(1, $request->query->getInt('page', 1));

        $result = $tipoMantenimientoRepository->search($q, $page);

        return $this->render('tipo_mantenimiento/index.html.twig', [
            'tipo_mantenimientos' => $result['items'],
            'total'               => $result['total'],
            'page'                => $result['page'],
            'totalPages'          => $result['totalPages'],
            'perPage'             => $result['perPage'],
            'q'                   => $q,
        ]);
    }

    #[Route('/new', name: 'app_tipo_mantenimiento_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $tipoMantenimiento = new TipoMantenimiento();
        $form = $this->createForm(TipoMantenimientoType::class, $tipoMantenimiento);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $entityManager->persist($tipoMantenimiento);
                $entityManager->flush();
                $this->addFlash('success', 'Tipo de mantenimiento creado correctamente.');
                return $this->redirectToRoute('app_tipo_mantenimiento_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Exception) {
                $this->addFlash('error', 'No se pudo guardar el tipo de mantenimiento. Inténtalo de nuevo.');
            }
        }

        return $this->render('tipo_mantenimiento/new.html.twig', [
            'tipo_mantenimiento' => $tipoMantenimiento,
            'form' => $form,
        ]);
    }

    #[Route('/{slug}', name: 'app_tipo_mantenimiento_show', methods: ['GET'])]
    public function show(#[MapEntity(mapping: ['slug' => 'slug'])] TipoMantenimiento $tipoMantenimiento): Response
    {
        return $this->render('tipo_mantenimiento/show.html.twig', [
            'tipo_mantenimiento' => $tipoMantenimiento,
        ]);
    }

    #[Route('/{slug}/edit', name: 'app_tipo_mantenimiento_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, #[MapEntity(mapping: ['slug' => 'slug'])] TipoMantenimiento $tipoMantenimiento, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TipoMantenimientoType::class, $tipoMantenimiento, ['is_edit' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $entityManager->flush();
                $this->addFlash('success', 'Tipo de mantenimiento actualizado correctamente.');
                return $this->redirectToRoute('app_tipo_mantenimiento_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Exception) {
                $this->addFlash('error', 'No se pudo guardar el tipo de mantenimiento. Inténtalo de nuevo.');
            }
        }

        return $this->render('tipo_mantenimiento/edit.html.twig', [
            'tipo_mantenimiento' => $tipoMantenimiento,
            'form' => $form,
        ]);
    }

    #[Route('/{slug}', name: 'app_tipo_mantenimiento_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, #[MapEntity(mapping: ['slug' => 'slug'])] TipoMantenimiento $tipoMantenimiento, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$tipoMantenimiento->getId(), $request->getPayload()->getString('_token'))) {
            try {
                $entityManager->remove($tipoMantenimiento);
                $entityManager->flush();
                $this->addFlash('success', 'Tipo de mantenimiento eliminado correctamente.');
            } catch (\Exception) {
                $this->addFlash('error', 'No se puede eliminar el tipo de mantenimiento porque está en uso.');
            }
        } else {
            $this->addFlash('error', 'Acción no válida. Por favor, inténtalo de nuevo.');
        }
        return $this->redirectToRoute('app_tipo_mantenimiento_index', [], Response::HTTP_SEE_OTHER);
    }
}
