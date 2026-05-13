<?php
namespace App\Controller;

use App\Entity\Marca;
use App\Form\MarcaType;
use App\Repository\MarcaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/marca')]
final class MarcaController extends AbstractController
{
    #[Route(name: 'app_marca_index', methods: ['GET'])]
    public function index(MarcaRepository $marcaRepository): Response
    {
        return $this->render('marca/index.html.twig', [
            'marcas' => $marcaRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_marca_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $marca = new Marca();
        $form = $this->createForm(MarcaType::class, $marca);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($marca);
            $entityManager->flush();
            $this->addFlash('success', 'Marca creada correctamente.');
            return $this->redirectToRoute('app_marca_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('marca/new.html.twig', [
            'marca' => $marca,
            'form' => $form,
        ]);
    }

    #[Route('/{slug}', name: 'app_marca_show', methods: ['GET'])]
    public function show(#[MapEntity(mapping: ['slug' => 'slug'])] Marca $marca): Response
    {
        return $this->render('marca/show.html.twig', [
            'marca' => $marca,
        ]);
    }

    #[Route('/{slug}/edit', name: 'app_marca_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, #[MapEntity(mapping: ['slug' => 'slug'])] Marca $marca, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(MarcaType::class, $marca);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Marca creada correctamente.');
            return $this->redirectToRoute('app_marca_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('marca/edit.html.twig', [
            'marca' => $marca,
            'form' => $form,
        ]);
    }

    #[Route('/{slug}', name: 'app_marca_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, #[MapEntity(mapping: ['slug' => 'slug'])] Marca $marca, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$marca->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($marca);
            $entityManager->flush();
            $this->addFlash('success', 'Marca eliminada correctamente.');
        }
        return $this->redirectToRoute('app_marca_index', [], Response::HTTP_SEE_OTHER);
    }
}
