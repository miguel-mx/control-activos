<?php
namespace App\Controller;

use App\Repository\AssetRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DashboardController extends AbstractController
{
    #[Route('/', name: 'app_dashboard')]
    public function index(AssetRepository $assetRepo): Response
    {
        return $this->render('dashboard/index.html.twig', $assetRepo->getDashboardStats());
    }
}
