<?php
namespace App\Controller;

use App\Entity\TipoPersona;
use App\Form\TipoPersonaType;
use App\Repository\TipoPersonaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/tipo/persona')]
final class TipoPersonaController extends AbstractController
{
    #[Route(name: 'app_tipo_persona_index', methods: ['GET'])]
    public function index(TipoPersonaRepository $tipoPersonaRepository): Response
    {
        return $this->render('tipo_persona/index.html.twig', [
            'tipo_personas' => $tipoPersonaRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_tipo_persona_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $tipoPersona = new TipoPersona();
        $form = $this->createForm(TipoPersonaType::class, $tipoPersona);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($tipoPersona);
            $entityManager->flush();
            $this->addFlash('success', 'Tipo de persona creada correctamente.');
            return $this->redirectToRoute('app_tipo_persona_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('tipo_persona/new.html.twig', [
            'tipo_persona' => $tipoPersona,
            'form' => $form,
        ]);
    }

    #[Route('/{slug}', name: 'app_tipo_persona_show', methods: ['GET'])]
    public function show(#[MapEntity(mapping: ['slug' => 'slug'])] TipoPersona $tipoPersona): Response
    {
        return $this->render('tipo_persona/show.html.twig', [
            'tipo_persona' => $tipoPersona,
        ]);
    }

    #[Route('/{slug}/edit', name: 'app_tipo_persona_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, #[MapEntity(mapping: ['slug' => 'slug'])] TipoPersona $tipoPersona, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TipoPersonaType::class, $tipoPersona);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
                $this->addFlash('success', 'Tipo de persona editada correctamente.');
            return $this->redirectToRoute('app_tipo_persona_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('tipo_persona/edit.html.twig', [
            'tipo_persona' => $tipoPersona,
            'form' => $form,
        ]);
    }

    #[Route('/{slug}', name: 'app_tipo_persona_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, #[MapEntity(mapping: ['slug' => 'slug'])] TipoPersona $tipoPersona, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$tipoPersona->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($tipoPersona);
            $entityManager->flush();
            $this->addFlash('success', 'Tipo de persona eliminada correctamente.');
        }
        return $this->redirectToRoute('app_tipo_persona_index', [], Response::HTTP_SEE_OTHER);
    }
}
