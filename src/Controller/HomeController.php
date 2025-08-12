<?php

namespace App\Controller;

use App\Repository\VoitureRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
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
    public function voiture(VoitureRepository $voitureRepository): Response
    {
        $voiture = $voitureRepository->findAll();

        return $this->render('voiture.html.twig', [
            'voitures' => $voiture,
        ]);
    }
}
