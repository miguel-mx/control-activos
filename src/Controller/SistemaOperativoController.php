<?php

namespace App\Controller;

use App\Entity\SistemaOperativo;
use App\Form\SistemaOperativoType;
use App\Repository\SistemaOperativoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/sistema-operativo')]
final class SistemaOperativoController extends AbstractController
{
    #[Route(name: 'app_sistema_operativo_index', methods: ['GET'])]
    public function index(Request $request, SistemaOperativoRepository $repo): Response
    {
        $q    = trim($request->query->getString('q', ''));
        $page = max(1, $request->query->getInt('page', 1));

        $result = $repo->search($q, $page);

        return $this->render('sistema_operativo/index.html.twig', [
            'sistemas'   => $result['items'],
            'total'      => $result['total'],
            'page'       => $result['page'],
            'totalPages' => $result['totalPages'],
            'perPage'    => $result['perPage'],
            'q'          => $q,
        ]);
    }

    #[Route('/new', name: 'app_sistema_operativo_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $sistema = new SistemaOperativo();
        $form    = $this->createForm(SistemaOperativoType::class, $sistema);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($sistema);
            $em->flush();
            $this->addFlash('success', 'Sistema operativo creado correctamente.');
            return $this->redirectToRoute('app_sistema_operativo_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('sistema_operativo/new.html.twig', [
            'sistema' => $sistema,
            'form'    => $form,
        ]);
    }

    #[Route('/{slug}', name: 'app_sistema_operativo_show', methods: ['GET'])]
    public function show(#[MapEntity(mapping: ['slug' => 'slug'])] SistemaOperativo $sistema): Response
    {
        return $this->render('sistema_operativo/show.html.twig', [
            'sistema' => $sistema,
        ]);
    }

    #[Route('/{slug}/edit', name: 'app_sistema_operativo_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, #[MapEntity(mapping: ['slug' => 'slug'])] SistemaOperativo $sistema, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(SistemaOperativoType::class, $sistema, ['is_edit' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Sistema operativo actualizado correctamente.');
            return $this->redirectToRoute('app_sistema_operativo_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('sistema_operativo/edit.html.twig', [
            'sistema' => $sistema,
            'form'    => $form,
        ]);
    }

    #[Route('/{slug}', name: 'app_sistema_operativo_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, #[MapEntity(mapping: ['slug' => 'slug'])] SistemaOperativo $sistema, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $sistema->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($sistema);
            $em->flush();
            $this->addFlash('success', 'Sistema operativo eliminado correctamente.');
        }

        return $this->redirectToRoute('app_sistema_operativo_index', [], Response::HTTP_SEE_OTHER);
    }
}
