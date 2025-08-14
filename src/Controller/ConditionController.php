<?php

namespace App\Controller;

use App\Entity\Condition;
use App\Form\ConditionType;
use App\Repository\ConditionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ConditionController extends AbstractController
{
    #[Route('/condition', name: 'condition')]
    public function index(ConditionRepository $conditionRepository, Request $request): Response
    {
        $page = $request->query->getInt('page', 1);
        $limit = 10; // Number of conditions per page
        $offset = ($page - 1) * $limit;
        $tousConditions = $conditionRepository->findAll();
        $conditions = array_slice($tousConditions, $offset, $limit);
        $totalConditions = count($tousConditions);
        $totalPages = ceil($totalConditions / $limit);

        return $this->render('condition/index.html.twig', [
            'conditions' => $conditions,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalConditions' => $totalConditions,
        ]);
    }

    #[Route('/condition/new', name: 'condition_new')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $condition = new Condition();
        $form = $this->createForm(ConditionType::class, $condition);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($condition);
            $entityManager->flush();

            return $this->redirectToRoute('condition');
        }

        return $this->render('condition/new.html.twig',[
            'form' => $form->createView()
        ]);
    }

    #[Route('/condition/{id}', name: 'condition_show')]
    public function show(Condition $condition): Response
    {
        if (!$condition) {
            throw $this->createNotFoundException('Condition not found');
        }
        return $this->render('condition/show.html.twig', [
            'condition' => $condition
        ]);
    }

    #[Route('/condition/edit/{id}', name: 'condition_edit')]
    public function edit(Request $request, EntityManagerInterface $entityManager, ConditionRepository $conditionRepository, int $id): Response
    {
        $condition = $conditionRepository->find($id);
        if (!$condition) {
            throw $this->createNotFoundException('Condition not found');
        }
        $form = $this->createForm(ConditionType::class, $condition);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            return $this->redirectToRoute('condition_show', ['id' => $condition->getId()]);
        }

        return $this->render('condition/edit.html.twig', [
            'form' => $form->createView(),
            'condition' => $condition
        ]);
    }

    #[Route('/condition/delete/{id}', name: 'condition_delete')]
    public function delete(Request $request, 
     EntityManagerInterface $entityManager, 
     ConditionRepository $conditionRepository, int $id): Response
    {
        $condition = $conditionRepository->find($id);
        if (!$condition) {
            throw $this->createNotFoundException('Condition not found');
        }

        $entityManager->remove($condition);
        $entityManager->flush();
        return $this->redirectToRoute('condition');
    }

}
