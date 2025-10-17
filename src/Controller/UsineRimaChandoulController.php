<?php

namespace App\Controller;

use App\Entity\UsineRimaChandoul;
use App\Form\UsineRimaChandoulType;
use App\Repository\UsineRimaChandoulRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UsineRimaChandoulController extends AbstractController
{
    #[Route('/usine', name: 'app_usine')]
    public function index(): Response
    {
        return $this->render('usine_rima_chandoul/index.html.twig', [
            'controller_name' => 'UsineRimaChandoulController',
        ]);
    }

    #[Route('/usine/list', name: 'app_usine_list')]
    public function usineList(UsineRimaChandoulRepository $repository): Response
    {
        $usines = $repository->findAll();
        
        return $this->render('usine_rima_chandoul/list.html.twig', [
            'usines' => $usines,
        ]);
    }

    #[Route('/usine/details/{id}', name: 'app_usine_details')]
    public function usineDetails($id, UsineRimaChandoulRepository $repository): Response
    {
        $usine = $repository->find($id);
        
        return $this->render('usine_rima_chandoul/details.html.twig', [
            'title' => 'Détails de l\'usine',
            'usine' => $usine,
        ]);
    }

    #[Route('/usine/create', name: 'app_usine_create')]
    public function usineCreate(Request $request, EntityManagerInterface $em): Response
    {
        $usine = new UsineRimaChandoul();
        $form = $this->createForm(UsineRimaChandoulType::class, $usine);
        $form->handleRequest($request);
        
        if($form->isSubmitted() && $form->isValid()){
            $em->persist($usine);
            $em->flush();
            return $this->redirectToRoute('app_usine_list');
        }
        
        return $this->render('usine_rima_chandoul/form.html.twig', [
            'title' => 'Ajouter une usine',
            'form' => $form
        ]);
    }

    #[Route('/usine/update/{id}', name: 'app_usine_update')]
    public function usineUpdate($id, Request $request, EntityManagerInterface $em, UsineRimaChandoulRepository $repository): Response
    {
        $usine = $repository->find($id);
        $form = $this->createForm(UsineRimaChandoulType::class, $usine);
        $form->handleRequest($request);
        
        if($form->isSubmitted() && $form->isValid()){
            $em->flush();
            return $this->redirectToRoute('app_usine_list');
        }
        
        return $this->render('usine_rima_chandoul/form.html.twig', [
            'title' => 'Modifier l\'usine',
            'form' => $form
        ]);
    }

    #[Route('/usine/delete/{id}', name: 'app_usine_delete')]
    public function usineDelete($id, EntityManagerInterface $em, UsineRimaChandoulRepository $repository): Response
    {
        $usine = $repository->find($id);
        $em->remove($usine);
        $em->flush();
        
        return $this->redirectToRoute('app_usine_list');
    }

    // 7. AJOUTER UNE USINE (sans formulaire) 
    #[Route('/usine/add', name: 'app_usine_add')]
    public function usineAdd(EntityManagerInterface $em): Response
    {
        $usine = new UsineRimaChandoul();
        $usine->setNom('Usine Test');
        $usine->setNbMateriel(50);
        $usine->setDateProduction(new \DateTime('2025-01-15'));
        $usine->setStatut(true);
        
        $em->persist($usine);
        $em->flush();
        
        dd($usine);
    }
}