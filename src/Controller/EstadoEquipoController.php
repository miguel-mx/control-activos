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
    public function index(EstadoEquipoRepository $estadoEquipoRepository): Response
    {
        return $this->render('estado_equipo/index.html.twig', [
            'estado_equipos' => $estadoEquipoRepository->findAll(),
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
            $entityManager->persist($estadoEquipo);
            $entityManager->flush();
            $this->addFlash('success', 'Estado creado correctamente.');
            return $this->redirectToRoute('app_estado_equipo_index', [], Response::HTTP_SEE_OTHER);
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
        $form = $this->createForm(EstadoEquipoType::class, $estadoEquipo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Estado editado correctamente.');
            return $this->redirectToRoute('app_estado_equipo_index', [], Response::HTTP_SEE_OTHER);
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
            $entityManager->remove($estadoEquipo);
            $entityManager->flush();
            $this->addFlash('success', 'Estado Eliminado correctamente.');
        }
        return $this->redirectToRoute('app_estado_equipo_index', [], Response::HTTP_SEE_OTHER);
    }
}
