<?php
namespace App\Controller;

use App\Entity\Persona;
use App\Form\PersonaType;
use App\Repository\PersonaRepository;
use App\Service\ActividadLogService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Component\Security\Http\Attribute\IsGranted;
#[Route('/persona')]
final class PersonaController extends AbstractController
{
    #[Route(name: 'app_persona_index', methods: ['GET'])]
    public function index(Request $request, PersonaRepository $personaRepository): Response
    {
        $q    = trim($request->query->getString('q', ''));
        $page = max(1, $request->query->getInt('page', 1));

        $result = $personaRepository->search($q, $page);

        return $this->render('persona/index.html.twig', [
            'personas'    => $result['items'],
            'assetCounts' => $result['assetCounts'],
            'total'       => $result['total'],
            'page'        => $result['page'],
            'totalPages'  => $result['totalPages'],
            'perPage'     => $result['perPage'],
            'q'           => $q,
        ]);
    }

    #[Route('/new', name: 'app_persona_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $entityManager, ActividadLogService $actLog): Response
    {
        $persona = new Persona();
        $form = $this->createForm(PersonaType::class, $persona);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $entityManager->persist($persona);
                $entityManager->flush();
                $actLog->log('crear', 'Persona', 'Persona creada: ' . $persona->getNombre() . ' ' . $persona->getApellidos(), $persona->getId(), $persona->getSlug());
                $this->addFlash('success', 'Persona creada correctamente.');
                return $this->redirectToRoute('app_persona_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Exception) {
                $this->addFlash('error', 'No se pudo guardar la persona. Inténtalo de nuevo.');
            }
        }

        return $this->render('persona/new.html.twig', [
            'persona' => $persona,
            'form' => $form,
        ]);
    }

    #[Route('/{slug}', name: 'app_persona_show', methods: ['GET'])]
    public function show(#[MapEntity(mapping: ['slug' => 'slug'])] Persona $persona): Response
    {
        return $this->render('persona/show.html.twig', [
            'persona' => $persona,
        ]);
    }

    #[Route('/{slug}/edit', name: 'app_persona_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, #[MapEntity(mapping: ['slug' => 'slug'])] Persona $persona, EntityManagerInterface $entityManager, ActividadLogService $actLog): Response
    {
        $form = $this->createForm(PersonaType::class, $persona, ['is_edit' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $entityManager->flush();
                $actLog->log('editar', 'Persona', 'Persona editada: ' . $persona->getNombre() . ' ' . $persona->getApellidos(), $persona->getId(), $persona->getSlug());
                $this->addFlash('success', 'Persona actualizada correctamente.');
                return $this->redirectToRoute('app_persona_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Exception) {
                $this->addFlash('error', 'No se pudo guardar la persona. Inténtalo de nuevo.');
            }
        }

        return $this->render('persona/edit.html.twig', [
            'persona' => $persona,
            'form' => $form,
        ]);
    }

    #[Route('/{slug}', name: 'app_persona_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, #[MapEntity(mapping: ['slug' => 'slug'])] Persona $persona, EntityManagerInterface $entityManager, ActividadLogService $actLog): Response
    {
        if ($this->isCsrfTokenValid('delete'.$persona->getId(), $request->getPayload()->getString('_token'))) {
            $label = $persona->getNombre() . ' ' . $persona->getApellidos();
            try {
                $entityManager->remove($persona);
                $entityManager->flush();
                $actLog->log('eliminar', 'Persona', 'Persona eliminada: ' . $label);
                $this->addFlash('success', 'Persona eliminada correctamente.');
            } catch (\Exception) {
                $this->addFlash('error', 'No se puede eliminar la persona porque tiene activos asociados.');
            }
        } else {
            $this->addFlash('error', 'Acción no válida. Por favor, inténtalo de nuevo.');
        }
        return $this->redirectToRoute('app_persona_index', [], Response::HTTP_SEE_OTHER);
    }
}
