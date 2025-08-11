<?php

namespace App\Controller;

use App\Entity\Voiture;
use App\Form\VoitureType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class VoitureController extends AbstractController
{
    #[Route('/voiture/creer', name: 'creer_voiture')]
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
}
