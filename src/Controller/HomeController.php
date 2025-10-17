<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/home', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }

    #[Route('/hi/{name}', name:'app_home_hi')]
    public function hi($name): Response{
        return new Response('Hi '. $name);
    }

    #[Route('/hello/{name}/{age}', name:'app_home_hello')]
    public function hello($name, $age): Response{
        $products=[
            ["id"=> 1, "nom" => "Pro1", "price" => 50],
            ["id"=> 2, "nom" => "Pro2", "price" => 35],
            ["id"=> 3, "nom" => "Pro3", "price" => 150]
        ];
        //dump($products);
        //die();
        //dd($products);
        return $this->render('home/hello.html.twig',[
            "name" => $name,
            "age" => $age,
            "products" => $products
        ]);
    }

}
