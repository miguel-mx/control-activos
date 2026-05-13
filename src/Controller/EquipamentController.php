<?php
namespace App\Controller;

use App\Entity\Equipament;
use App\Form\EquipamentType;
use App\Repository\EquipamentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/equipament')]
final class EquipamentController extends AbstractController
{
    #[Route(name: 'app_equipament_index', methods: ['GET'])]
    public function index(EquipamentRepository $equipamentRepository): Response
    {
        return $this->render('equipament/index.html.twig', [
            'equipaments' => $equipamentRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_equipament_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $equipament = new Equipament();
        $form = $this->createForm(EquipamentType::class, $equipament);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // Calcular estado automáticamente
            $estadoRepo = $entityManager->getRepository(\App\Entity\EstadoEquipo::class);
            if ($equipament->getPersona() !== null) {
                $equipament->setEstadoEquipo($estadoRepo->findOneBy(['nombre' => 'Asignado']));
            } else {
                $equipament->setEstadoEquipo($estadoRepo->findOneBy(['nombre' => 'Disponible']));
            }
            $entityManager->persist($equipament);
            $entityManager->flush();
            $this->addFlash('success', 'Equipo creado correctamente.');
            return $this->redirectToRoute('app_equipament_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('equipament/new.html.twig', [
            'equipament' => $equipament,
            'form' => $form,
        ]);
    }

    #[Route('/{slug}', name: 'app_equipament_show', methods: ['GET'])]
    public function show(#[MapEntity(mapping: ['slug' => 'slug'])] Equipament $equipament): Response
    {
        return $this->render('equipament/show.html.twig', [
            'equipament' => $equipament,
        ]);
    }

    #[Route('/{slug}/edit', name: 'app_equipament_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, #[MapEntity(mapping: ['slug' => 'slug'])] Equipament $equipament, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(EquipamentType::class, $equipament);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // Calcular estado automáticamente
            $estadoRepo = $entityManager->getRepository(\App\Entity\EstadoEquipo::class);
            if ($equipament->getPersona() !== null) {
                $equipament->setEstadoEquipo($estadoRepo->findOneBy(['nombre' => 'Asignado']));
            } else {
                $equipament->setEstadoEquipo($estadoRepo->findOneBy(['nombre' => 'Disponible']));
            }

            $entityManager->flush();
            $this->addFlash('success', 'Equipo actualizado correctamente.');
            return $this->redirectToRoute('app_equipament_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('equipament/edit.html.twig', [
            'equipament' => $equipament,
            'form' => $form,
        ]);
    }

    #[Route('/{slug}', name: 'app_equipament_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, #[MapEntity(mapping: ['slug' => 'slug'])] Equipament $equipament, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$equipament->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($equipament);
            $entityManager->flush();
            $this->addFlash('success', 'Equipo eliminado correctamente.');
        }
        return $this->redirectToRoute('app_equipament_index', [], Response::HTTP_SEE_OTHER);
    }
}
