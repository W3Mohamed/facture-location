<?php

namespace App\Controller;

use App\Entity\Paramettre;
use App\Form\ParamettreType;
use App\Repository\ParamettreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ParamettreController extends AbstractController
{
    #[Route('/paramettre', name: 'paramettre')]
    public function index(Request $request, EntityManagerInterface $entityManager,
     ParamettreRepository $paramettreRepository): Response
    {
        $paramettre = $paramettreRepository->find(1);
        if (!$paramettre) {
            $paramettre = new Paramettre();
        }
        $form = $this->createForm(ParamettreType::class, $paramettre);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($paramettre);
            $entityManager->flush();

            $this->addFlash('success', 'Paramètre enregistré avec succès !');
            return $this->redirectToRoute('paramettre');
        }

        return $this->render('paramettre/index.html.twig', [
            'form' => $form->createView(),
            'paramettre' => $paramettre,
        ]);
    }
}
