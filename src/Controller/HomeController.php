<?php

namespace App\Controller;

use App\Repository\VoitureRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        return $this->render('index.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }

    #[Route('/voiture', name: 'voiture')]
    public function voiture(VoitureRepository $voitureRepository, Request $request): Response
    {
        $page = $request->query->getInt('page', 1);
        $limit = 10; // Nombre de voitures par page
        $allVoiture = $voitureRepository->findBy([],['id' => 'DESC']);

        // Pagination manuelle
        $totalVoitures = count($allVoiture);
        $totalPages = ceil($totalVoitures / $limit);
        $offset = ($page - 1) * $limit;
        $voiture = array_slice($allVoiture, $offset, $limit);

        return $this->render('voiture.html.twig', [
            'voitures' => $voiture,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'limit' => $limit,
            'total_items' => $totalVoitures
        ]);
    }
}
