<?php

namespace App\Controller;

use App\Entity\Levantamiento;
use App\Entity\LevantamientoEscaneo;
use App\Entity\LevantamientoUbicacion;
use App\Form\LevantamientoType;
use App\Repository\AssetRepository;
use App\Repository\LevantamientoRepository;
use App\Repository\LocationRepository;
use App\Service\ActividadLogService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/levantamiento')]
#[IsGranted('ROLE_USER')]
final class LevantamientoController extends AbstractController
{
    #[Route('', name: 'app_levantamiento_index', methods: ['GET'])]
    public function index(LevantamientoRepository $repo): Response
    {
        return $this->render('levantamiento/index.html.twig', [
            'levantamientos' => $repo->findAllOrderedByRecent(),
        ]);
    }

    #[Route('/new', name: 'app_levantamiento_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $em, ActividadLogService $actLog): Response
    {
        $levantamiento = new Levantamiento();
        $levantamiento->setFechaInicio(new \DateTime());
        $levantamiento->setCreadoPor($this->getUser());

        $form = $this->createForm(LevantamientoType::class, $levantamiento);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($levantamiento);
            try {
                $em->flush();
                $actLog->log('crear', 'Levantamiento', 'Levantamiento creado: ' . $levantamiento->getNombre(), $levantamiento->getId(), $levantamiento->getSlug());
                $this->addFlash('success', 'Levantamiento creado. Agrega las ubicaciones que deseas auditar.');
                return $this->redirectToRoute('app_levantamiento_show', ['slug' => $levantamiento->getSlug()]);
            } catch (\Exception) {
                $this->addFlash('error', 'No se pudo crear el levantamiento. Inténtalo de nuevo.');
            }
        }

        return $this->render('levantamiento/new.html.twig', [
            'levantamiento' => $levantamiento,
            'form'          => $form,
        ]);
    }

    #[Route('/{slug}/reporte', name: 'app_levantamiento_reporte', methods: ['GET'])]
    public function reporte(
        #[MapEntity(mapping: ['slug' => 'slug'])] Levantamiento $levantamiento,
    ): Response {
        return $this->render('levantamiento/reporte.html.twig', [
            'levantamiento' => $levantamiento,
        ]);
    }

    #[Route('/{slug}/reporte/imprimir', name: 'app_levantamiento_reporte_print', methods: ['GET'])]
    public function reporte_print(
        #[MapEntity(mapping: ['slug' => 'slug'])] Levantamiento $levantamiento,
    ): Response {
        return $this->render('levantamiento/reporte_print.html.twig', [
            'levantamiento' => $levantamiento,
        ]);
    }

    #[Route('/{slug}/agregar', name: 'app_levantamiento_agregar_ubicacion', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function agregarUbicacion(
        Request $request,
        #[MapEntity(mapping: ['slug' => 'slug'])] Levantamiento $levantamiento,
        LocationRepository $locationRepo,
        EntityManagerInterface $em,
    ): Response {
        if (!$this->isCsrfTokenValid('agregar_ub_' . $levantamiento->getId(), $request->request->getString('_token'))) {
            $this->addFlash('error', 'Acción no válida.');
            return $this->redirectToRoute('app_levantamiento_show', ['slug' => $levantamiento->getSlug()]);
        }

        if ($levantamiento->isCerrado()) {
            $this->addFlash('error', 'El levantamiento está cerrado.');
            return $this->redirectToRoute('app_levantamiento_show', ['slug' => $levantamiento->getSlug()]);
        }

        $locationId = $request->request->getInt('location_id');
        $location   = $locationRepo->find($locationId);

        if (!$location || !$location->isActivo()) {
            $this->addFlash('error', 'Ubicación no válida.');
            return $this->redirectToRoute('app_levantamiento_show', ['slug' => $levantamiento->getSlug()]);
        }

        foreach ($levantamiento->getUbicaciones() as $ub) {
            if ($ub->getLocation()->getId() === $location->getId()) {
                $this->addFlash('warning', 'Esa ubicación ya fue agregada a este levantamiento.');
                return $this->redirectToRoute('app_levantamiento_ubicacion', [
                    'slug' => $levantamiento->getSlug(),
                    'id'   => $ub->getId(),
                ]);
            }
        }

        $levUbicacion = new LevantamientoUbicacion();
        $levUbicacion->setLocation($location);
        $levantamiento->addUbicacion($levUbicacion);
        $em->persist($levUbicacion);
        $em->flush();

        return $this->redirectToRoute('app_levantamiento_ubicacion', [
            'slug' => $levantamiento->getSlug(),
            'id'   => $levUbicacion->getId(),
        ]);
    }

    #[Route('/{slug}/delete', name: 'app_levantamiento_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(
        Request $request,
        #[MapEntity(mapping: ['slug' => 'slug'])] Levantamiento $levantamiento,
        EntityManagerInterface $em,
        ActividadLogService $actLog,
    ): Response {
        if (!$this->isCsrfTokenValid('delete_lev_' . $levantamiento->getId(), $request->request->getString('_token'))) {
            $this->addFlash('error', 'Acción no válida.');
            return $this->redirectToRoute('app_levantamiento_show', ['slug' => $levantamiento->getSlug()]);
        }

        $nombre = $levantamiento->getNombre();
        $em->remove($levantamiento);
        $em->flush();
        $actLog->log('eliminar', 'Levantamiento', 'Levantamiento eliminado: ' . $nombre);
        $this->addFlash('success', 'Levantamiento "' . $nombre . '" eliminado.');
        return $this->redirectToRoute('app_levantamiento_index');
    }

    #[Route('/{slug}/cerrar', name: 'app_levantamiento_cerrar', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function cerrar(
        Request $request,
        #[MapEntity(mapping: ['slug' => 'slug'])] Levantamiento $levantamiento,
        EntityManagerInterface $em,
        ActividadLogService $actLog,
    ): Response {
        if (!$this->isCsrfTokenValid('cerrar_lev_' . $levantamiento->getId(), $request->request->getString('_token'))) {
            $this->addFlash('error', 'Acción no válida.');
            return $this->redirectToRoute('app_levantamiento_show', ['slug' => $levantamiento->getSlug()]);
        }

        if ($levantamiento->isCerrado()) {
            $this->addFlash('warning', 'El levantamiento ya está cerrado.');
            return $this->redirectToRoute('app_levantamiento_show', ['slug' => $levantamiento->getSlug()]);
        }

        $levantamiento->setEstado(Levantamiento::ESTADO_CERRADO);
        $levantamiento->setFechaCierre(new \DateTime());
        $em->flush();
        $actLog->log('cerrar', 'Levantamiento', 'Levantamiento cerrado: ' . $levantamiento->getNombre(), $levantamiento->getId(), $levantamiento->getSlug());
        $this->addFlash('success', 'Levantamiento cerrado correctamente.');
        return $this->redirectToRoute('app_levantamiento_reporte', ['slug' => $levantamiento->getSlug()]);
    }

    #[Route('/{slug}', name: 'app_levantamiento_show', methods: ['GET'])]
    public function show(
        #[MapEntity(mapping: ['slug' => 'slug'])] Levantamiento $levantamiento,
        LocationRepository $locationRepo,
    ): Response {
        $usedLocationIds = array_map(
            fn(LevantamientoUbicacion $u) => $u->getLocation()->getId(),
            $levantamiento->getUbicaciones()->toArray()
        );

        $locationsDisponibles = array_values(array_filter(
            $locationRepo->findBy(['activo' => true], ['nombre' => 'ASC']),
            fn($l) => !in_array($l->getId(), $usedLocationIds, true)
        ));

        return $this->render('levantamiento/show.html.twig', [
            'levantamiento'       => $levantamiento,
            'locationsDisponibles' => $locationsDisponibles,
        ]);
    }

    #[Route('/{slug}/u/{id}', name: 'app_levantamiento_ubicacion', methods: ['GET'])]
    public function ubicacion(
        #[MapEntity(mapping: ['slug' => 'slug'])] Levantamiento $levantamiento,
        LevantamientoUbicacion $levUbicacion,
    ): Response {
        if ($levUbicacion->getLevantamiento()->getId() !== $levantamiento->getId()) {
            throw $this->createNotFoundException();
        }

        return $this->render('levantamiento/ubicacion.html.twig', [
            'levantamiento' => $levantamiento,
            'levUbicacion'  => $levUbicacion,
        ]);
    }

    #[Route('/{slug}/u/{id}/verificar', name: 'app_levantamiento_verificar', methods: ['POST'])]
    public function verificar(
        Request $request,
        #[MapEntity(mapping: ['slug' => 'slug'])] Levantamiento $levantamiento,
        LevantamientoUbicacion $levUbicacion,
        AssetRepository $assetRepo,
        EntityManagerInterface $em,
    ): JsonResponse {
        if ($levUbicacion->getLevantamiento()->getId() !== $levantamiento->getId()) {
            return new JsonResponse(['ok' => false, 'error' => 'No encontrado.'], 404);
        }

        if (!$this->isCsrfTokenValid('verificar_' . $levUbicacion->getId(), $request->request->getString('_token'))) {
            return new JsonResponse(['ok' => false, 'error' => 'Token inválido.'], 403);
        }

        if ($levUbicacion->isCerrada() || $levantamiento->isCerrado()) {
            return new JsonResponse(['ok' => false, 'error' => 'Esta ubicación ya está cerrada.'], 400);
        }

        $numeroInventario = trim($request->request->getString('numero_inventario'));
        if ($numeroInventario === '') {
            return new JsonResponse(['ok' => false, 'error' => 'Número de inventario vacío.'], 400);
        }

        $asset = $assetRepo->findOneBy(['numeroInventario' => $numeroInventario]);

        if ($asset !== null && $levUbicacion->isAssetYaEscaneado($asset->getId())) {
            return new JsonResponse([
                'ok'    => false,
                'error' => 'Este activo ya fue escaneado en esta ubicación.',
                'tipo'  => 'duplicado',
            ], 409);
        }

        $escaneo = new LevantamientoEscaneo();
        $escaneo->setLevantamientoUbicacion($levUbicacion);
        $escaneo->setNumeroInventario($numeroInventario);
        $escaneo->setRegistradoEn(new \DateTime());
        $escaneo->setRegistradoPor($this->getUser());

        $responseData = [];

        if ($asset === null) {
            $escaneo->setTipo(LevantamientoEscaneo::TIPO_NUEVO);
            $responseData = [
                'ok'               => true,
                'tipo'             => LevantamientoEscaneo::TIPO_NUEVO,
                'numeroInventario' => $numeroInventario,
                'descripcion'      => 'Activo no encontrado en el inventario.',
            ];
        } elseif ($asset->getLocation()?->getId() === $levUbicacion->getLocation()->getId()) {
            $escaneo->setAsset($asset);
            $escaneo->setTipo(LevantamientoEscaneo::TIPO_VERIFICADO);
            $responseData = [
                'ok'               => true,
                'tipo'             => LevantamientoEscaneo::TIPO_VERIFICADO,
                'assetId'          => $asset->getId(),
                'numeroInventario' => $asset->getNumeroInventario(),
                'tipoEquipo'       => $asset->getTipoEquipo()->getNombre(),
                'marca'            => $asset->getMarca()->getNombre(),
                'modelo'           => $asset->getModelo(),
            ];
        } else {
            $escaneo->setAsset($asset);
            $escaneo->setTipo(LevantamientoEscaneo::TIPO_NO_PERTENECE);
            $responseData = [
                'ok'               => true,
                'tipo'             => LevantamientoEscaneo::TIPO_NO_PERTENECE,
                'assetId'          => $asset->getId(),
                'numeroInventario' => $asset->getNumeroInventario(),
                'tipoEquipo'       => $asset->getTipoEquipo()->getNombre(),
                'marca'            => $asset->getMarca()->getNombre(),
                'modelo'           => $asset->getModelo(),
                'ubicacionReal'    => $asset->getLocation()?->getNombre() ?? 'Sin ubicación',
            ];
        }

        if ($levUbicacion->isPendiente()) {
            $levUbicacion->setEstado(LevantamientoUbicacion::ESTADO_EN_PROGRESO);
            $levUbicacion->setIniciadoEn(new \DateTime());
            $levUbicacion->setResponsable($this->getUser());
        }

        $em->persist($escaneo);
        $em->flush();

        $responseData['verificados']    = $levUbicacion->getVerificados()->count();
        $responseData['totalEsperados'] = $levUbicacion->getTotalEsperados();
        $responseData['porcentaje']     = $levUbicacion->getPorcentajeVerificado();

        return new JsonResponse($responseData);
    }

    #[Route('/{slug}/u/{id}/cerrar', name: 'app_levantamiento_cerrar_ubicacion', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function cerrarUbicacion(
        Request $request,
        #[MapEntity(mapping: ['slug' => 'slug'])] Levantamiento $levantamiento,
        LevantamientoUbicacion $levUbicacion,
        EntityManagerInterface $em,
    ): Response {
        if ($levUbicacion->getLevantamiento()->getId() !== $levantamiento->getId()) {
            throw $this->createNotFoundException();
        }

        if (!$this->isCsrfTokenValid('cerrar_ub_' . $levUbicacion->getId(), $request->request->getString('_token'))) {
            $this->addFlash('error', 'Acción no válida.');
            return $this->redirectToRoute('app_levantamiento_ubicacion', [
                'slug' => $levantamiento->getSlug(),
                'id'   => $levUbicacion->getId(),
            ]);
        }

        if ($levUbicacion->isCerrada()) {
            $this->addFlash('warning', 'Esta ubicación ya estaba cerrada.');
        } elseif ($levantamiento->isCerrado()) {
            $this->addFlash('warning', 'El levantamiento ya está cerrado.');
        } else {
            if ($levUbicacion->isPendiente()) {
                $levUbicacion->setEstado(LevantamientoUbicacion::ESTADO_EN_PROGRESO);
                $levUbicacion->setIniciadoEn(new \DateTime());
                $levUbicacion->setResponsable($this->getUser());
            }
            $levUbicacion->setEstado(LevantamientoUbicacion::ESTADO_CERRADA);
            $levUbicacion->setCerradoEn(new \DateTime());
            $em->flush();
            $this->addFlash('success', 'Ubicación "' . $levUbicacion->getLocation()->getNombre() . '" cerrada.');
        }

        return $this->redirectToRoute('app_levantamiento_show', ['slug' => $levantamiento->getSlug()]);
    }
}
