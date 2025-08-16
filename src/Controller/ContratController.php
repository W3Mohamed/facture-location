<?php

namespace App\Controller;

use App\Entity\Contrat;
use App\Form\ContratType;
use App\Repository\ConditionRepository;
use App\Repository\ContratRepository;
use App\Repository\ParamettreRepository;
use App\Service\PdfGeneratorService;
use Doctrine\ORM\EntityManagerInterface;
use SebastianBergmann\Diff\Diff;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/contrat')]
final class ContratController extends AbstractController
{
    #[Route('/', name: 'contrat')]
    public function index(ContratRepository $contratRepository, Request $request): Response
    {
        $search = $request->query->get('search', '');
        $page = $request->query->getInt('page', 1);
        $limit = 10; // Nombre de contrats par page
        $allContrats = $contratRepository->searchByNom($search);
        // Pagination manuelle
        $totalContrats = count($allContrats);
        $totalPages = ceil($totalContrats / $limit);
        $offset = ($page - 1) * $limit;
        $contrats = array_slice($allContrats, $offset, $limit);
        $nbEnCours = 0;
        $nbTermine = 0;
        foreach($allContrats as $contrat){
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

            // mettre status terminé si la date de fin est dépassée
            
            if($contrat->getFin() < new \DateTime()){
                $contrat->status = 'terminé';
                $nbTermine += 1;
            }else{
                $contrat->status = 'en cours';  
                $nbEnCours += 1;
            }
            
        }

        return $this->render('contrat/index.html.twig', [
            'contrats' => $contrats,  
            'nbEnCours' => $nbEnCours,
            'nbTermine' => $nbTermine, 
            'current_page' => $page,
            'total_pages' => $totalPages,
            'limit' => $limit,
            'total_items' => $totalContrats,
            'search' => $search,
        ]);
    }

    #[Route('/creer', name: 'creer_contrat')]
    public function creer(Request $request, EntityManagerInterface $entityManager): Response
    {
        $contrat = new Contrat();
        $form = $this->createForm(ContratType::class, $contrat);

        $form->handleRequest($request);

        if($form->isSubmitted() and $form->isValid()){
            $contrat->setCreatedAt(new \DateTime());
            $entityManager->persist($contrat);
            $entityManager->flush();

            $this->addFlash('success', 'Le contrat a été créé avec succès');
            return $this->redirectToRoute('contrat');
        }

        return $this->render('contrat/creer.html.twig', [
           'form' => $form->createView(), 
        ]);
    }

    #[Route('/modifier/{id}', name: 'modifier_contrat')]
    public function modifier(Request $request, Contrat $contrat, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ContratType::class, $contrat);
        $form->handleRequest($request);
        if($form->isSubmitted() and $form->isValid()){
            $entityManager->flush();

            $this->addFlash('success', 'Le contrat a été modifié avec succès');
            return $this->redirectToRoute('contrat');
        }
        return $this->render('contrat/modifier.html.twig', [
            'form' => $form->createView(),
            'contrat' => $contrat,
        ]);
    }

    #[Route('/supprimer/{id}', name: 'supprimer_contrat')]
    public function supprimer(Contrat $contrat, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($contrat);
        $entityManager->flush();

        $this->addFlash('success', 'Le contrat a été supprimé avec succès');
        return $this->redirectToRoute('contrat');
    }

    #[Route('/details/{id}', name: 'details_contrat')]
    public function details(Contrat $contrat): Response
    {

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
        $initial = $total;

        if($contrat->getRemise() !== null and $contrat->getRemise() > 0){
            $total -= ($total * $contrat->getRemise() / 100);
        }

        return $this->render('contrat/details.html.twig', [
            'contrat' => $contrat,
            'initial' => $initial,
            'total' => $total,
            'duree' => $duree
        ]);
    }

    #[Route('/contrat/pdf/{id}', name: 'contrat_pdf')]
    public function generatePdf(
        int $id,
        ContratRepository $contratRepository,
        ParamettreRepository $paramettreRepository,
        ConditionRepository $conditionRepository,
        PdfGeneratorService $pdfGenerator
     ): Response {
        $contrat = $contratRepository->find($id);
        if (!$contrat) {
            throw $this->createNotFoundException('Contrat non trouvé');
        }

        $parametre = $paramettreRepository->find(1); 
        $conditions = $conditionRepository->findAll();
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
        $initial = $total;

        if($contrat->getRemise() !== null and $contrat->getRemise() > 0){
            $total -= ($total * $contrat->getRemise() / 100);
        }

        $pdfContent = $pdfGenerator->generateContratPdf([
            'contrat' => $contrat,
            'parametre' => $parametre,
            'conditions' => $conditions,
            'voiture' => $voiture,
            'duree' => $duree,
            'initial' => $initial,
            'total' => $total,
        ]);

        $response = new Response($pdfContent);
        $response->headers->set('Content-Type', 'application/pdf');
        //$response->headers->set('Content-Disposition', 'attachment; filename="contrat_location_'.$contrat->getId().'.pdf"');
        $response->headers->set('Content-Disposition', 'inline; filename="contrat_location_'.$contrat->getId().'.pdf"');
        return $response;
    }

}
