<?php
namespace App\Controller;

use App\Entity\SystemUser;
use App\Form\SystemUserType;
use App\Repository\SystemUserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/system/user')]
#[IsGranted('ROLE_ADMIN')]
final class SystemUserController extends AbstractController
{
    #[Route(name: 'app_system_user_index', methods: ['GET'])]
    public function index(SystemUserRepository $systemUserRepository): Response
    {
        return $this->render('system_user/index.html.twig', [
            'system_users' => $systemUserRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_system_user_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $hasher): Response
    {
        $systemUser = new SystemUser();
        $form = $this->createForm(SystemUserType::class, $systemUser, ['es_nuevo' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $roles = $form->get('roles')->getData();
            $systemUser->setRoles([$roles]);
            $systemUser->setPassword($hasher->hashPassword($systemUser, $form->get('password')->getData()));
            try {
                $entityManager->persist($systemUser);
                $entityManager->flush();
                $this->addFlash('success', 'Usuario creado correctamente.');
                return $this->redirectToRoute('app_system_user_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Exception) {
                $this->addFlash('error', 'No se pudo crear el usuario. Inténtalo de nuevo.');
            }
        }

        return $this->render('system_user/new.html.twig', [
            'system_user' => $systemUser,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_system_user_show', methods: ['GET'])]
    public function show(SystemUser $systemUser): Response
    {
        return $this->render('system_user/show.html.twig', [
            'system_user' => $systemUser,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_system_user_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, SystemUser $systemUser, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(SystemUserType::class, $systemUser, ['es_nuevo' => false]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $roles = $form->get('roles')->getData();
            $systemUser->setRoles([$roles]);
            try {
                $entityManager->flush();
                $this->addFlash('success', 'Usuario actualizado correctamente.');
                return $this->redirectToRoute('app_system_user_index', [], Response::HTTP_SEE_OTHER);
            } catch (\Exception) {
                $this->addFlash('error', 'No se pudo actualizar el usuario. Inténtalo de nuevo.');
            }
        }

        return $this->render('system_user/edit.html.twig', [
            'system_user' => $systemUser,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_system_user_delete', methods: ['POST'])]
    public function delete(Request $request, SystemUser $systemUser, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$systemUser->getId(), $request->getPayload()->getString('_token'))) {
            try {
                $entityManager->remove($systemUser);
                $entityManager->flush();
                $this->addFlash('success', 'Usuario eliminado correctamente.');
            } catch (\Exception) {
                $this->addFlash('error', 'No se pudo eliminar el usuario. Inténtalo de nuevo.');
            }
        } else {
            $this->addFlash('error', 'Acción no válida. Por favor, inténtalo de nuevo.');
        }
        return $this->redirectToRoute('app_system_user_index', [], Response::HTTP_SEE_OTHER);
    }
}
