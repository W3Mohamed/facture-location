<?php

namespace App\Controller;

use App\Repository\ContratRepository;
use App\Repository\VoitureRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(ContratRepository $contratRepository,
     VoitureRepository $voitureRepository): Response
    {
        $contrats = $contratRepository->findAll();
        $recentContrats = array_slice($contrats, -5); // Derniers 5 contrats
        $totalContrats = count($contrats);
        $totalVoitures = count($voitureRepository->findAll());

        $contratActifs = array_filter($contrats, function ($contrat) {
            $contratDateDebut = $contrat->getDebut();
            $contratDateFin = $contrat->getFin();
            $currentDate = new \DateTime();
            return $contratDateDebut <= $currentDate && $contratDateFin >= $currentDate;
        });
        $totalContratsActifs = count($contratActifs);
        $totalVoituresDisponibles = $totalVoitures - $totalContratsActifs;

        // les contrats de ce mois 
        $contratsDuMois = array_filter($contrats, function ($contrat) {
            $dateDebut = $contrat->getDebut();
            return $dateDebut->format('Y-m') === (new \DateTime())->format('Y-m');
        });
        $totalContratsDuMois = count($contratsDuMois);
        $pourcentageAugmentation = $totalContratsDuMois > 0 ? (($totalContratsDuMois / $totalContrats) * 100) : 0;        
        
        $revenueDuMois = 0;
        foreach($contratsDuMois as $contrat){
            $voiture = $contrat->getVoiture();
            $type = $contrat->getType();
            $interval = $contrat->getDebut()->diff($contrat->getFin());
            if($type === 'jour'){
                $duree = $interval->days; 
                $prix = $voiture->getPrixJour();
            }else{
                $duree = max(1, $interval->m + ($interval->y * 12));
                $prix = $voiture->getPrixMois();

            }
            $total = $prix * $duree;
            if($contrat->getRemise() !== null and $contrat->getRemise() > 0){
                $total -= ($total * $contrat->getRemise() / 100);
            }
            $contrat->total = $total;

            $revenueDuMois += $total;
        }

        return $this->render('index.html.twig', [
            'totalContrats' => $totalContrats,
            'totalContratsActifs' => $totalContratsActifs,
            'totalVoitures' => $totalVoitures,
            'totalVoituresDisponibles' => $totalVoituresDisponibles,
            'pourcentageAugmentation' => $pourcentageAugmentation,
            'revenueDuMois' => $revenueDuMois,
            'recentContrats' => $recentContrats,
        ]);
    }

    #[Route('/voiture', name: 'voiture')]
    public function voiture(VoitureRepository $voitureRepository,
     Request $request): Response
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
