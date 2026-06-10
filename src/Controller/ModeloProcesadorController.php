<?php

namespace App\Controller;

use App\Entity\ModeloProcesador;
use App\Form\ModeloProcesadorType;
use App\Repository\ModeloProcesadorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/modelo-procesador')]
final class ModeloProcesadorController extends AbstractController
{
    #[Route(name: 'app_modelo_procesador_index', methods: ['GET'])]
    public function index(Request $request, ModeloProcesadorRepository $repo): Response
    {
        $q    = trim($request->query->getString('q', ''));
        $page = max(1, $request->query->getInt('page', 1));

        $result = $repo->search($q, $page);

        return $this->render('modelo_procesador/index.html.twig', [
            'modelos'    => $result['items'],
            'total'      => $result['total'],
            'page'       => $result['page'],
            'totalPages' => $result['totalPages'],
            'perPage'    => $result['perPage'],
            'q'          => $q,
        ]);
    }

    #[Route('/new', name: 'app_modelo_procesador_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $modelo = new ModeloProcesador();
        $form   = $this->createForm(ModeloProcesadorType::class, $modelo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($modelo);
            $em->flush();
            $this->addFlash('success', 'Modelo de procesador creado correctamente.');
            return $this->redirectToRoute('app_modelo_procesador_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('modelo_procesador/new.html.twig', [
            'modelo' => $modelo,
            'form'   => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_modelo_procesador_show', methods: ['GET'])]
    public function show(ModeloProcesador $modelo): Response
    {
        return $this->render('modelo_procesador/show.html.twig', [
            'modelo' => $modelo,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_modelo_procesador_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, ModeloProcesador $modelo, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(ModeloProcesadorType::class, $modelo, ['is_edit' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Modelo de procesador actualizado correctamente.');
            return $this->redirectToRoute('app_modelo_procesador_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('modelo_procesador/edit.html.twig', [
            'modelo' => $modelo,
            'form'   => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_modelo_procesador_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, ModeloProcesador $modelo, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $modelo->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($modelo);
            $em->flush();
            $this->addFlash('success', 'Modelo de procesador eliminado correctamente.');
        }

        return $this->redirectToRoute('app_modelo_procesador_index', [], Response::HTTP_SEE_OTHER);
    }
}
