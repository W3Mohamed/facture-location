<?php

namespace App\Controller;

use App\Entity\Voiture;
use App\Form\VoitureType;
use App\Repository\ParamettreRepository;
use App\Repository\VoitureRepository;
use App\Service\PdfGeneratorService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/voiture')]
final class VoitureController extends AbstractController
{
    #[Route('/creer', name: 'creer_voiture')]
    public function index(EntityManagerInterface $entityManager,Request $request): Response
    {
        $voiture = new Voiture();
        $form = $this->createForm(VoitureType::class, $voiture);

        $form->handleRequest($request); 

        if( $form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('image')->getData();
            
            if ($imageFile) {
                $newFilename = uniqid().'.'.$imageFile->guessExtension();
                // Déplacer le fichier vers le répertoire de stockage
                $imageFile->move(
                    $this->getParameter('kernel.project_dir').'/public/images/voitures',
                    $newFilename
                );
                $voiture->setImage($newFilename);
            }

            $entityManager->persist($voiture);
            $entityManager->flush();

            $this->addFlash('success', 'La voiture a été ajoutée avec succès');
            return $this->redirectToRoute('voiture');
        }


        return $this->render('voiture/creer.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/modifier/{id}', name: 'modifier_voiture')]
    public function modifier(EntityManagerInterface $entityManager, Request $request, Voiture $voiture): Response
    {

        $form = $this->createForm(VoitureType::class, $voiture);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('image')->getData();

            if ($imageFile) {
                $newFilename = uniqid().'.'.$imageFile->guessExtension();
                // Déplacer le fichier vers le répertoire de stockage
                $imageFile->move(
                    $this->getParameter('kernel.project_dir').'/public/images/voitures',
                    $newFilename
                );
                $voiture->setImage($newFilename);
            }

            $entityManager->flush();

            $this->addFlash('success', 'La voiture a été modifiée avec succès');
            return $this->redirectToRoute('voiture');
        }

        return $this->render('voiture/modifier.html.twig', [
            'form' => $form->createView(),
            'voiture' => $voiture,
        ]);
    }

    #[Route('/supprimer/{id}', name: 'supprimer_voiture')]
    public function supprimer(EntityManagerInterface $entityManager, Voiture $voiture): Response
    {
        $entityManager->remove($voiture);
        $entityManager->flush();
        $this->addFlash('success', 'La voiture a été supprimée avec succès');
        return $this->redirectToRoute('voiture');
    }

    #[Route('/afficher/{id}', name: 'afficher_voiture')]
    public function afficher(Voiture $voiture): Response
    {
        return $this->render('voiture/afficher.html.twig', [
            'voiture' => $voiture,
        ]);
    }

    #[Route('/pdf', name: 'catalogue_pdf')]
    public function generatePdf(ParamettreRepository $paramettreRepository,
     PdfGeneratorService $pdfGenerator, VoitureRepository $voitureRepository): Response {

        $parametre = $paramettreRepository->find(1); 
        $voitures = $voitureRepository->findAll();

        $pdfContent = $pdfGenerator->generateCataloguePdf([
            'voitures' => $voitures,
            'parametre' => $parametre,
        ]);

        $response = new Response($pdfContent);
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition', 'inline; filename="catalogue_voitures.pdf"');
        return $response;
    }

}
