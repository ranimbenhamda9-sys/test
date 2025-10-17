<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\UsineBenHamdaRanimRepository;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\UsineBenHamdaRanim;
use App\Form\UsineBenHamdaRanimType;


final class UsinebenhamdaranimController extends AbstractController
{
    #[Route('/usinebenhamdaranim', name: 'app_usine_ben_hamda_ranim')]
    public function index(): Response
    {
        return $this->render('usine_ben_hamda_ranim/index.html.twig', [
            'controller_name' => 'UsinebenhamdaranimController',
        ]);
    }
  #[Route('/usinebenhamdaranim/list', name: 'app_usine_ben_hamda_ranim_list')]
    public function list(UsinebenhamdaranimRepository $UsinebenhamdaranimRepository): Response
    {
        $UsinebenhamdaranimRepository = $UsinebenhamdaranimRepository->findAll();

        return $this->render('usinebenhamdaranim/list.html.twig', [
            'usines' => $UsinebenhamdaranimRepository,
        ]);
    }
    #[Route('/usinebenhamdaranim/add', name: 'app_usine_ben_hamda_ranim_add')]
public function add(Request $request, EntityManagerInterface $em): Response
{
    $usine = new UsineBenHamdaRanim();

    $form = $this->createForm(UsineBenHamdaRanimType::class, $usine);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $em->persist($usine);
        $em->flush();

        return $this->redirectToRoute('app_usine_ben_hamda_ranim_list');
    }

    return $this->render('usinebenhamdaranim/add.html.twig', [
        'form' => $form->createView(),
    ]);
}


  
    #[Route('/usinebenhamdaranim/details/{id}', name: 'app_usine_ben_hamda_ranim_details')]
    public function details(UsineBenHamdaRanim $usine = null): Response
    {
        return $this->render('usinebenhamdaranim/details.html.twig', [
            'usine' => $usine,
        ]);
    }

    
    #[Route('/usinebenhamdaranim/edit/{id}', name: 'app_usine_ben_hamda_ranim_edit')]
    public function edit(Request $request, UsineBenHamdaRanim $usine, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(UsineBenHamdaRanimType::class, $usine);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('app_usine_ben_hamda_ranim_list');
        }

        return $this->render('usinebenhamdaranim/edit.html.twig', [
            'form' => $form->createView(),
            'usine' => $usine,
        ]);
    }

   
    #[Route('/usinebenhamdaranim/delete/{id}', name: 'app_usine_ben_hamda_ranim_delete')]
    public function delete(UsineBenHamdaRanim $usine, EntityManagerInterface $em): Response
    {
        $em->remove($usine);
        $em->flush();

        return $this->redirectToRoute('app_usine_ben_hamda_ranim_list');
    }

}
