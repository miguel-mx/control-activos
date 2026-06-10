<?php

namespace App\Controller;

use App\Entity\VersionSO;
use App\Form\VersionSOType;
use App\Repository\VersionSORepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/version-so')]
final class VersionSOController extends AbstractController
{
    #[Route(name: 'app_version_so_index', methods: ['GET'])]
    public function index(Request $request, VersionSORepository $repo): Response
    {
        $q    = trim($request->query->getString('q', ''));
        $page = max(1, $request->query->getInt('page', 1));

        $result = $repo->search($q, $page);

        return $this->render('version_so/index.html.twig', [
            'versiones'  => $result['items'],
            'total'      => $result['total'],
            'page'       => $result['page'],
            'totalPages' => $result['totalPages'],
            'perPage'    => $result['perPage'],
            'q'          => $q,
        ]);
    }

    #[Route('/new', name: 'app_version_so_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $version = new VersionSO();
        $form    = $this->createForm(VersionSOType::class, $version);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($version);
            $em->flush();
            $this->addFlash('success', 'Versión creada correctamente.');
            return $this->redirectToRoute('app_version_so_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('version_so/new.html.twig', [
            'version' => $version,
            'form'    => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_version_so_show', methods: ['GET'])]
    public function show(VersionSO $version): Response
    {
        return $this->render('version_so/show.html.twig', [
            'version' => $version,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_version_so_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, VersionSO $version, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(VersionSOType::class, $version, ['is_edit' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Versión actualizada correctamente.');
            return $this->redirectToRoute('app_version_so_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('version_so/edit.html.twig', [
            'version' => $version,
            'form'    => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_version_so_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, VersionSO $version, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $version->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($version);
            $em->flush();
            $this->addFlash('success', 'Versión eliminada correctamente.');
        }

        return $this->redirectToRoute('app_version_so_index', [], Response::HTTP_SEE_OTHER);
    }
}
