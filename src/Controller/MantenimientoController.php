<?php

namespace App\Controller;

use App\Entity\Asset;
use App\Entity\Mantenimiento;
use App\Form\MantenimientoType;
use App\Repository\MantenimientoRepository;
use App\Repository\TipoMantenimientoRepository;
use App\Service\ActividadLogService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/mantenimiento')]
final class MantenimientoController extends AbstractController
{
    #[Route(name: 'app_mantenimiento_index', methods: ['GET'])]
    public function index(
        Request $request,
        MantenimientoRepository $repo,
        TipoMantenimientoRepository $tipoRepo,
    ): Response {
        $q      = trim($request->query->getString('q', ''));
        $page   = max(1, $request->query->getInt('page', 1));
        $estado = $request->query->get('estado', '');  // 'abierto', 'cerrado', ''
        $tipoId = (int) $request->query->get('tipo_id', 0) ?: null;

        $filters = [];
        if ($estado === 'abierto') {
            $filters['vigente'] = true;
        } elseif ($estado === 'cerrado') {
            $filters['vigente'] = false;
        }
        if ($tipoId) {
            $filters['tipoMantenimiento'] = $tipoRepo->find($tipoId);
        }

        $result = $repo->search($q, $page, $filters);

        return $this->render('mantenimiento/index.html.twig', [
            'mantenimientos' => $result['items'],
            'total'          => $result['total'],
            'page'           => $result['page'],
            'totalPages'     => $result['totalPages'],
            'perPage'        => $result['perPage'],
            'q'              => $q,
            'filterEstado'   => $estado,
            'filterTipo'     => $tipoId ? $tipoRepo->find($tipoId) : null,
            'tipos'          => $tipoRepo->findBy(['activo' => true], ['nombre' => 'ASC']),
        ]);
    }

    #[Route('/new/{slug}', name: 'app_mantenimiento_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(
        Request $request,
        #[MapEntity(mapping: ['slug' => 'slug'])] Asset $asset,
        MantenimientoRepository $mantenimientoRepo,
        EntityManagerInterface $em,
        ActividadLogService $actLog,
    ): Response {
        if ($mantenimientoRepo->findVigenteByAsset($asset) !== null) {
            $this->addFlash('warning', 'Este activo ya tiene un mantenimiento en curso.');
            return $this->redirectToRoute('app_asset_show', ['slug' => $asset->getSlug()]);
        }

        $mantenimiento = new Mantenimiento();
        $mantenimiento->setAsset($asset);
        $mantenimiento->setFechaInicio(new \DateTime());

        $form = $this->createForm(MantenimientoType::class, $mantenimiento);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $estadoEnMant = $em->getRepository(\App\Entity\EstadoEquipo::class)
                ->findOneBy(['slug' => 'en-mantenimiento']);

            if ($estadoEnMant === null) {
                $this->addFlash('error', 'No existe el estado "En mantenimiento". Créalo en el catálogo de estados.');
                return $this->redirectToRoute('app_asset_show', ['slug' => $asset->getSlug()]);
            }

            $mantenimiento->setEstadoAnterior($asset->getEstadoEquipo());
            $asset->setEstadoEquipo($estadoEnMant);

            $em->persist($mantenimiento);

            try {
                $em->flush();
                $actLog->log('abrir', 'Mantenimiento', 'Mantenimiento abierto en ' . $asset->getNumeroInventario(), $mantenimiento->getId());
                $this->addFlash('success', 'Mantenimiento abierto correctamente.');
                return $this->redirectToRoute('app_asset_show', ['slug' => $asset->getSlug()]);
            } catch (\Exception) {
                $this->addFlash('error', 'No se pudo guardar el mantenimiento. Inténtalo de nuevo.');
            }
        }

        return $this->render('mantenimiento/new.html.twig', [
            'asset'         => $asset,
            'mantenimiento' => $mantenimiento,
            'form'          => $form,
        ]);
    }

    #[Route('/{id}/close', name: 'app_mantenimiento_close', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function close(
        Request $request,
        Mantenimiento $mantenimiento,
        EntityManagerInterface $em,
        ActividadLogService $actLog,
    ): Response {
        if (!$mantenimiento->isVigente()) {
            $this->addFlash('warning', 'Este mantenimiento ya está cerrado.');
            return $this->redirectToRoute('app_mantenimiento_show', ['id' => $mantenimiento->getId()]);
        }

        $form = $this->createForm(MantenimientoType::class, $mantenimiento, ['is_close' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $asset = $mantenimiento->getAsset();
            $asset->setEstadoEquipo($mantenimiento->getEstadoAnterior());

            try {
                $em->flush();
                $actLog->log('cerrar', 'Mantenimiento', 'Mantenimiento cerrado en ' . $asset->getNumeroInventario(), $mantenimiento->getId());
                $this->addFlash('success', 'Mantenimiento cerrado correctamente.');
                return $this->redirectToRoute('app_asset_show', ['slug' => $asset->getSlug()]);
            } catch (\Exception) {
                $this->addFlash('error', 'No se pudo cerrar el mantenimiento. Inténtalo de nuevo.');
            }
        }

        return $this->render('mantenimiento/close.html.twig', [
            'mantenimiento' => $mantenimiento,
            'form'          => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_mantenimiento_show', methods: ['GET'])]
    public function show(Mantenimiento $mantenimiento): Response
    {
        return $this->render('mantenimiento/show.html.twig', [
            'mantenimiento' => $mantenimiento,
        ]);
    }

    #[Route('/{id}', name: 'app_mantenimiento_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(
        Request $request,
        Mantenimiento $mantenimiento,
        EntityManagerInterface $em,
        ActividadLogService $actLog,
    ): Response {
        if ($this->isCsrfTokenValid('delete' . $mantenimiento->getId(), $request->getPayload()->getString('_token'))) {
            $asset = $mantenimiento->getAsset();

            // Si estaba abierto, restaurar el estado anterior antes de borrar
            if ($mantenimiento->isVigente() && $mantenimiento->getEstadoAnterior() !== null) {
                $asset->setEstadoEquipo($mantenimiento->getEstadoAnterior());
            }

            try {
                $em->remove($mantenimiento);
                $em->flush();
                $actLog->log('eliminar', 'Mantenimiento', 'Mantenimiento eliminado de ' . $asset->getNumeroInventario());
                $this->addFlash('success', 'Mantenimiento eliminado correctamente.');
            } catch (\Exception) {
                $this->addFlash('error', 'No se pudo eliminar el mantenimiento.');
            }
        } else {
            $this->addFlash('error', 'Acción no válida. Por favor, inténtalo de nuevo.');
        }

        return $this->redirectToRoute('app_asset_show', ['slug' => $asset->getSlug()]);
    }
}
