<?php

namespace App\Controller;

use App\Repository\AssetRepository;
use App\Repository\LocationRepository;
use App\Repository\PersonaRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SearchController extends AbstractController
{
    #[Route('/buscar', name: 'app_search', methods: ['GET'])]
    public function index(
        Request $request,
        AssetRepository $assetRepo,
        PersonaRepository $personaRepo,
        LocationRepository $locationRepo,
    ): Response {
        $q = trim($request->query->getString('q', ''));

        if ($exact = $assetRepo->findOneByExactIdentifier($q)) {
            return $this->redirectToRoute('app_asset_show', ['slug' => $exact->getSlug()]);
        }

        $assets    = $q !== '' ? $assetRepo->search($q, 1, perPage: 8) : null;
        $personas  = $q !== '' ? $personaRepo->search($q, 1, perPage: 8) : null;
        $locations = $q !== '' ? $locationRepo->search($q, 1, perPage: 8) : null;

        // Un único activo y nada más encontrado: ir directo al detalle.
        if ($assets && $assets['total'] === 1 && $personas['total'] === 0 && $locations['total'] === 0) {
            return $this->redirectToRoute('app_asset_show', ['slug' => $assets['items'][0]->getSlug()]);
        }

        return $this->render('search/results.html.twig', [
            'q'         => $q,
            'assets'    => $assets,
            'personas'  => $personas,
            'locations' => $locations,
        ]);
    }
}
