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

        $assets    = $q !== '' ? $assetRepo->search($q, 1, perPage: 8) : null;
        $personas  = $q !== '' ? $personaRepo->search($q, 1, perPage: 8) : null;
        $locations = $q !== '' ? $locationRepo->search($q, 1, perPage: 8) : null;

        return $this->render('search/results.html.twig', [
            'q'         => $q,
            'assets'    => $assets,
            'personas'  => $personas,
            'locations' => $locations,
        ]);
    }
}
