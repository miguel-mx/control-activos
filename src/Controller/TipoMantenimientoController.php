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
    public function index(TipoMantenimientoRepository $tipoMantenimientoRepository): Response
    {
        return $this->render('tipo_mantenimiento/index.html.twig', [
            'tipo_mantenimientos' => $tipoMantenimientoRepository->findAll(),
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
            $entityManager->persist($tipoMantenimiento);
            $entityManager->flush();
            return $this->redirectToRoute('app_tipo_mantenimiento_index', [], Response::HTTP_SEE_OTHER);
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
        $form = $this->createForm(TipoMantenimientoType::class, $tipoMantenimiento);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            return $this->redirectToRoute('app_tipo_mantenimiento_index', [], Response::HTTP_SEE_OTHER);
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
            $entityManager->remove($tipoMantenimiento);
            $entityManager->flush();
        }
        return $this->redirectToRoute('app_tipo_mantenimiento_index', [], Response::HTTP_SEE_OTHER);
    }
}
