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
    public function index(Request $request, TipoPersonaRepository $tipoPersonaRepository): Response
    {
        $q    = trim($request->query->getString('q', ''));
        $page = max(1, $request->query->getInt('page', 1));

        $result = $tipoPersonaRepository->search($q, $page);

        return $this->render('tipo_persona/index.html.twig', [
            'tipo_personas' => $result['items'],
            'total'         => $result['total'],
            'page'          => $result['page'],
            'totalPages'    => $result['totalPages'],
            'perPage'       => $result['perPage'],
            'q'             => $q,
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
            try {
                $entityManager->persist($tipoPersona);
                $entityManager->flush();
                $this->addFlash('success', 'Tipo de persona creado correctamente.');
                return $this->redirectToRoute('app_tipo_persona_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Exception) {
                $this->addFlash('error', 'No se pudo guardar el tipo de persona. Inténtalo de nuevo.');
            }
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
        $form = $this->createForm(TipoPersonaType::class, $tipoPersona, ['is_edit' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $entityManager->flush();
                $this->addFlash('success', 'Tipo de persona actualizado correctamente.');
                return $this->redirectToRoute('app_tipo_persona_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Exception) {
                $this->addFlash('error', 'No se pudo guardar el tipo de persona. Inténtalo de nuevo.');
            }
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
            try {
                $entityManager->remove($tipoPersona);
                $entityManager->flush();
                $this->addFlash('success', 'Tipo de persona eliminado correctamente.');
            } catch (\Exception) {
                $this->addFlash('error', 'No se puede eliminar el tipo de persona porque tiene personas asociadas.');
            }
        } else {
            $this->addFlash('error', 'Acción no válida. Por favor, inténtalo de nuevo.');
        }
        return $this->redirectToRoute('app_tipo_persona_index', [], Response::HTTP_SEE_OTHER);
    }
}
