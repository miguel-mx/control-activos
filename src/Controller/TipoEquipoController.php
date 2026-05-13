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
    public function index(TipoEquipoRepository $tipoEquipoRepository): Response
    {
        return $this->render('tipo_equipo/index.html.twig', [
            'tipo_equipos' => $tipoEquipoRepository->findAll(),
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
            $entityManager->persist($tipoEquipo);
            $entityManager->flush();
            $this->addFlash('success', 'TIpo de equipo creado correctamente.');
            return $this->redirectToRoute('app_tipo_equipo_index', [], Response::HTTP_SEE_OTHER);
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
        $form = $this->createForm(TipoEquipoType::class, $tipoEquipo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Tipo de equipo eliminado correctamente.');
            return $this->redirectToRoute('app_tipo_equipo_index', [], Response::HTTP_SEE_OTHER);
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
            $entityManager->remove($tipoEquipo);
            $entityManager->flush();
            $this->addFlash('success', 'TIpo de equipo creado correctamente.');
        }
        return $this->redirectToRoute('app_tipo_equipo_index', [], Response::HTTP_SEE_OTHER);
    }
}
