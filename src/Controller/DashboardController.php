<?php
namespace App\Controller;

use App\Repository\AsignacionHistorialRepository;
use App\Repository\AssetRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DashboardController extends AbstractController
{
    #[Route('/', name: 'app_dashboard')]
    public function index(AssetRepository $assetRepo, AsignacionHistorialRepository $historialRepo): Response
    {
        return $this->render('dashboard/index.html.twig', array_merge(
            $assetRepo->getDashboardStats(),
            ['ultimasAsignaciones' => $historialRepo->findLatest(8)],
        ));
    }
}
