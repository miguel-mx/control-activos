<?php

namespace App\Controller;

use App\Entity\Asset;
use App\Entity\ComputerDetail;
use App\Entity\PrinterDetail;
use App\Entity\ServerDetail;
use App\Entity\TabletDetail;
use App\Enum\CategoriaActivo;
use App\Form\AsignacionType;
use App\Form\AssetType;
use App\Form\ComputerDetailType;
use App\Form\PrinterDetailType;
use App\Form\ServerDetailType;
use App\Form\TabletDetailType;
use App\Entity\AsignacionHistorial;
use App\Repository\AsignacionHistorialRepository;
use App\Repository\AssetRepository;
use App\Repository\EstadoEquipoRepository;
use App\Repository\MantenimientoRepository;
use App\Repository\MarcaRepository;
use App\Repository\TipoEquipoRepository;
use App\Repository\TipoPersonaRepository;
use App\Service\ActividadLogService;
use App\Service\AsignacionHistorialService;
use App\Service\AssetPhotoUploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/asset')]
final class AssetController extends AbstractController
{
    #[Route(name: 'app_asset_index', methods: ['GET'])]
    public function index(
        Request $request,
        AssetRepository $assetRepository,
        MarcaRepository $marcaRepo,
        TipoEquipoRepository $tipoRepo,
        EstadoEquipoRepository $estadoRepo,
        TipoPersonaRepository $tipoPersonaRepo,
    ): Response {
        $q    = trim($request->query->getString('q', ''));
        $page = max(1, $request->query->getInt('page', 1));

        $marcaId       = (int) $request->query->get('marca_id', 0) ?: null;
        $tipoId        = (int) $request->query->get('tipo_id', 0) ?: null;
        $estadoId      = (int) $request->query->get('estado_id', 0) ?: null;
        $tipoPersonaId = (int) $request->query->get('tipo_persona_id', 0) ?: null;

        $marca        = $marcaId       ? $marcaRepo->find($marcaId)            : null;
        $tipoEquipo   = $tipoId        ? $tipoRepo->find($tipoId)              : null;
        $estadoEquipo = $estadoId      ? $estadoRepo->find($estadoId)          : null;
        $tipoPersona  = $tipoPersonaId ? $tipoPersonaRepo->find($tipoPersonaId) : null;

        $hasFilters = $marca || $tipoEquipo || $estadoEquipo || $tipoPersona;
        if (!$hasFilters && $exact = $assetRepository->findOneByExactIdentifier($q)) {
            return $this->redirectToRoute('app_asset_show', ['slug' => $exact->getSlug()]);
        }

        $result = $assetRepository->search($q, $page, filters: [
            'marca'        => $marca,
            'tipoEquipo'   => $tipoEquipo,
            'estadoEquipo' => $estadoEquipo,
            'tipoPersona'  => $tipoPersona,
        ]);

        // Búsqueda con un único resultado: ir directo al detalle.
        if ($q !== '' && $result['total'] === 1) {
            return $this->redirectToRoute('app_asset_show', ['slug' => $result['items'][0]->getSlug()]);
        }

        return $this->render('asset/index.html.twig', [
            'assets'            => $result['items'],
            'total'             => $result['total'],
            'page'              => $result['page'],
            'totalPages'        => $result['totalPages'],
            'perPage'           => $result['perPage'],
            'q'                 => $q,
            'marcas'            => $marcaRepo->findBy([], ['nombre' => 'ASC']),
            'tipos'             => $tipoRepo->findBy([], ['nombre' => 'ASC']),
            'estados'           => $estadoRepo->findBy([], ['nombre' => 'ASC']),
            'tipoPersonas'      => $tipoPersonaRepo->findBy([], ['nombre' => 'ASC']),
            'filterMarca'       => $marca,
            'filterTipo'        => $tipoEquipo,
            'filterEstado'      => $estadoEquipo,
            'filterTipoPersona' => $tipoPersona,
        ]);
    }

    #[Route('/new', name: 'app_asset_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $entityManager, AssetPhotoUploader $uploader, AsignacionHistorialService $historialService, ActividadLogService $actLog): Response
    {
        $asset        = new Asset();
        $form         = $this->createForm(AssetType::class, $asset);
        $computerForm = $this->createForm(ComputerDetailType::class, new ComputerDetail());
        $printerForm  = $this->createForm(PrinterDetailType::class,  new PrinterDetail());
        $tabletForm   = $this->createForm(TabletDetailType::class,   new TabletDetail());
        $serverForm   = $this->createForm(ServerDetailType::class,   new ServerDetail());

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $activeDetailForm = $this->resolveDetailForm(
                $asset->getTipoEquipo()?->getCategoriaActivo(),
                $computerForm, $printerForm, $tabletForm, $serverForm
            );

            $detailValid = $this->handleDetailForm($activeDetailForm, $request);

            if ($detailValid) {
                $photoFile = $form->get('photoFile')->getData();
                if ($photoFile) {
                    $asset->setPhotoFilename($uploader->upload($photoFile));
                }

                $this->applyAutoStatus($asset, $entityManager);
                $entityManager->persist($asset);
                $historialService->registrarAsignacionInicial($asset);

                if ($activeDetailForm !== null) {
                    $detail = $activeDetailForm->getData();
                    $detail->setAsset($asset);
                    $entityManager->persist($detail);
                }

                try {
                    $entityManager->flush();
                    $actLog->log('crear', 'Asset', 'Activo creado: ' . $asset->getNumeroInventario(), $asset->getId(), $asset->getSlug());
                    $this->addFlash('success', 'Activo creado correctamente.');
                    return $this->redirectToRoute('app_asset_index', [], Response::HTTP_SEE_OTHER);
                } catch (\Exception) {
                    $this->addFlash('error', 'No se pudo guardar el activo. Inténtalo de nuevo.');
                }
            }
        }

        return $this->render('asset/new.html.twig', [
            'asset'        => $asset,
            'form'         => $form,
            'computerForm' => $computerForm,
            'printerForm'  => $printerForm,
            'tabletForm'   => $tabletForm,
            'serverForm'   => $serverForm,
        ]);
    }

    #[Route('/{slug}', name: 'app_asset_show', methods: ['GET'])]
    public function show(#[MapEntity(mapping: ['slug' => 'slug'])] Asset $asset, AsignacionHistorialRepository $historialRepo, MantenimientoRepository $mantenimientoRepo): Response
    {
        return $this->render('asset/show.html.twig', [
            'asset'                => $asset,
            'historial'            => $historialRepo->findHistorialParaAsset($asset),
            'asignacionForm'       => $this->createForm(AsignacionType::class, $asset),
            'mantenimientos'       => $mantenimientoRepo->search('', 1, ['asset' => $asset], 50)['items'],
            'mantenimientoVigente' => $mantenimientoRepo->findVigenteByAsset($asset),
        ]);
    }

    #[Route('/{slug}/edit', name: 'app_asset_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, #[MapEntity(mapping: ['slug' => 'slug'])] Asset $asset, EntityManagerInterface $entityManager, AssetPhotoUploader $uploader, AsignacionHistorialService $historialService, ActividadLogService $actLog): Response
    {
        $asignacionAnterior = [
            'persona'     => $asset->getPersona(),
            'location'    => $asset->getLocation(),
            'tipoPersona' => $asset->getTipoPersona(),
        ];

        $form         = $this->createForm(AssetType::class, $asset, ['is_edit' => true]);
        $computerForm = $this->createForm(ComputerDetailType::class, $asset->getComputerDetail() ?? new ComputerDetail());
        $printerForm  = $this->createForm(PrinterDetailType::class,  $asset->getPrinterDetail()  ?? new PrinterDetail());
        $tabletForm   = $this->createForm(TabletDetailType::class,   $asset->getTabletDetail()   ?? new TabletDetail());
        $serverForm   = $this->createForm(ServerDetailType::class,   $asset->getServerDetail()   ?? new ServerDetail());

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $activeDetailForm = $this->resolveDetailForm(
                $asset->getTipoEquipo()?->getCategoriaActivo(),
                $computerForm, $printerForm, $tabletForm, $serverForm
            );

            $detailValid = $this->handleDetailForm($activeDetailForm, $request);

            if ($detailValid) {
                $photoFile = $form->get('photoFile')->getData();
                if ($photoFile) {
                    if ($asset->getPhotoFilename()) {
                        $uploader->remove($asset->getPhotoFilename());
                    }
                    $asset->setPhotoFilename($uploader->upload($photoFile));
                }

                $this->applyAutoStatus($asset, $entityManager);
                $historialService->registrarCambioAsignacion($asset, $asignacionAnterior);

                $activeCategoria = $asset->getTipoEquipo()?->getCategoriaActivo();
                if ($activeCategoria !== CategoriaActivo::Computer && ($d = $asset->getComputerDetail()) !== null) {
                    $entityManager->remove($d);
                }
                if ($activeCategoria !== CategoriaActivo::Printer && ($d = $asset->getPrinterDetail()) !== null) {
                    $entityManager->remove($d);
                }
                if ($activeCategoria !== CategoriaActivo::Tablet && ($d = $asset->getTabletDetail()) !== null) {
                    $entityManager->remove($d);
                }
                if ($activeCategoria !== CategoriaActivo::Server && ($d = $asset->getServerDetail()) !== null) {
                    $entityManager->remove($d);
                }

                if ($activeDetailForm !== null) {
                    $detail = $activeDetailForm->getData();
                    $detail->setAsset($asset);
                    $entityManager->persist($detail);
                }

                try {
                    $entityManager->flush();
                    $actLog->log('editar', 'Asset', 'Activo editado: ' . $asset->getNumeroInventario(), $asset->getId(), $asset->getSlug());
                    $this->addFlash('success', 'Activo actualizado correctamente.');
                    return $this->redirectToRoute('app_asset_index', [], Response::HTTP_SEE_OTHER);
                } catch (\Exception) {
                    $this->addFlash('error', 'No se pudo guardar el activo. Inténtalo de nuevo.');
                }
            }
        }

        return $this->render('asset/edit.html.twig', [
            'asset'        => $asset,
            'form'         => $form,
            'computerForm' => $computerForm,
            'printerForm'  => $printerForm,
            'tabletForm'   => $tabletForm,
            'serverForm'   => $serverForm,
        ]);
    }

    #[Route('/{slug}/asignar', name: 'app_asset_assign', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function assign(Request $request, #[MapEntity(mapping: ['slug' => 'slug'])] Asset $asset, EntityManagerInterface $entityManager, AsignacionHistorialService $historialService, AsignacionHistorialRepository $historialRepo, ActividadLogService $actLog): Response
    {
        $anterior = [
            'persona'     => $asset->getPersona(),
            'location'    => $asset->getLocation(),
            'tipoPersona' => $asset->getTipoPersona(),
        ];

        $form = $this->createForm(AsignacionType::class, $asset);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $notas = $form->get('notas')->getData();
            $this->applyAutoStatus($asset, $entityManager);
            $historialService->registrarCambioAsignacion($asset, $anterior, $notas ?: null);
            try {
                $entityManager->flush();
                $persona = $asset->getPersona();
                $desc = 'Asignado ' . $asset->getNumeroInventario() . ($persona ? ' a ' . $persona->getNombre() . ' ' . $persona->getApellidos() : ' (sin encargado)');
                $actLog->log('asignar', 'Asset', $desc, $asset->getId(), $asset->getSlug());
                $this->addFlash('success', 'Asignación actualizada correctamente.');
                return $this->redirectToRoute('app_asset_show', ['slug' => $asset->getSlug()], Response::HTTP_SEE_OTHER);
            } catch (\Exception) {
                $this->addFlash('error', 'No se pudo guardar la asignación. Inténtalo de nuevo.');
            }
        }

        return $this->render('asset/show.html.twig', [
            'asset'          => $asset,
            'historial'      => $historialRepo->findHistorialParaAsset($asset),
            'asignacionForm' => $form,
            'openModal'      => true,
        ]);
    }

    #[Route('/{slug}', name: 'app_asset_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, #[MapEntity(mapping: ['slug' => 'slug'])] Asset $asset, EntityManagerInterface $entityManager, AssetPhotoUploader $uploader, ActividadLogService $actLog): Response
    {
        if ($this->isCsrfTokenValid('delete' . $asset->getId(), $request->getPayload()->getString('_token'))) {
            $label = $asset->getNumeroInventario();
            try {
                if ($asset->getPhotoFilename()) {
                    $uploader->remove($asset->getPhotoFilename());
                }
                $entityManager->remove($asset);
                $entityManager->flush();
                $actLog->log('eliminar', 'Asset', 'Activo eliminado: ' . $label);
                $this->addFlash('success', 'Activo eliminado correctamente.');
            } catch (\Exception) {
                $this->addFlash('error', 'No se pudo eliminar el activo. Inténtalo de nuevo.');
            }
        } else {
            $this->addFlash('error', 'Acción no válida. Por favor, inténtalo de nuevo.');
        }
        return $this->redirectToRoute('app_asset_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{slug}/asignacion/{id}/delete', name: 'app_asset_asignacion_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function deleteAsignacion(Request $request, #[MapEntity(mapping: ['slug' => 'slug'])] Asset $asset, AsignacionHistorial $asignacionHistorial, EntityManagerInterface $entityManager, ActividadLogService $actLog): Response
    {
        if ($this->isCsrfTokenValid('delete_asig_' . $asignacionHistorial->getId(), $request->getPayload()->getString('_token'))) {
            try {
                $entityManager->remove($asignacionHistorial);
                $entityManager->flush();
                $actLog->log('eliminar', 'AsignacionHistorial', 'Asignación eliminada de ' . $asset->getNumeroInventario(), $asset->getId(), $asset->getSlug());
                $this->addFlash('success', 'Registro de asignación eliminado.');
            } catch (\Exception) {
                $this->addFlash('error', 'No se pudo eliminar el registro.');
            }
        } else {
            $this->addFlash('error', 'Acción no válida.');
        }
        return $this->redirectToRoute('app_asset_show', ['slug' => $asset->getSlug()], Response::HTTP_SEE_OTHER);
    }

    private function resolveDetailForm(
        ?CategoriaActivo $categoria,
        FormInterface $computerForm,
        FormInterface $printerForm,
        FormInterface $tabletForm,
        FormInterface $serverForm,
    ): ?FormInterface {
        return match($categoria) {
            CategoriaActivo::Computer => $computerForm,
            CategoriaActivo::Printer  => $printerForm,
            CategoriaActivo::Tablet   => $tabletForm,
            CategoriaActivo::Server   => $serverForm,
            default                   => null,
        };
    }

    private function handleDetailForm(?FormInterface $form, Request $request): bool
    {
        if ($form === null) {
            return true;
        }
        $form->handleRequest($request);
        return $form->isSubmitted() && $form->isValid();
    }

    private function applyAutoStatus(Asset $asset, EntityManagerInterface $em): void
    {
        // No sobreescribir el estado si hay un mantenimiento activo
        if ($em->getRepository(\App\Entity\Mantenimiento::class)->findVigenteByAsset($asset) !== null) {
            return;
        }
        $estadoRepo = $em->getRepository(\App\Entity\EstadoEquipo::class);
        $nombre     = $asset->getPersona() !== null ? 'Asignado' : 'Disponible';
        $asset->setEstadoEquipo($estadoRepo->findOneBy(['nombre' => $nombre]));
    }
}
