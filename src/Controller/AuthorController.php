<?php

namespace App\Controller;

use App\Entity\Author;
use App\Form\AuthorType;
use App\Repository\AuthorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AuthorController extends AbstractController
{
    // ------------------------
    // Méthode pour afficher la liste des auteurs
    // ------------------------
    #[Route('/authors', name: 'app_author_list')]
    public function list(AuthorRepository $authorRepository): Response
    {
        $authors = $authorRepository->findAll();

        return $this->render('author/index.html.twig', [
            'authors' => $authors,
        ]);
    }

    // ------------------------
    // Méthode pour ajouter un auteur avec données statiques
    // ------------------------
    #[Route('/authors/add_static', name: 'app_author_add_static')]
    public function addAuthor(EntityManagerInterface $entityManager, AuthorRepository $authorRepository): Response
    {
        // Vérifier si l'email existe déjà
        $existingAuthor = $authorRepository->findOneBy(['email' => 'ranim@example.com']);

        if ($existingAuthor) {
            return new Response('L\'auteur existe déjà dans la base de données.');
        }

        // Créer un nouvel auteur avec des données statiques
        $author = new Author();
        $author->setUsername('ranim');
        $author->setEmail('ranim@example.com');

        // Persister l'entité
        $entityManager->persist($author);
        $entityManager->flush();

        return new Response('Auteur ajouté avec succès !');
    }

    // ------------------------
    // Méthode pour ajouter un auteur via formulaire
    // ------------------------
    #[Route('/authors/add', name: 'app_author_add')]
    public function add(Request $request, EntityManagerInterface $entityManager): Response
    {
        $author = new Author();

        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($author);
            $entityManager->flush();

            return $this->redirectToRoute('app_author_list');
        }

        return $this->render('author/add.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    // ------------------------
// Méthode pour supprimer un auteur
// ------------------------
#[Route('/authors/delete/{id}', name: 'app_author_delete')]
public function delete(Author $author, EntityManagerInterface $entityManager): Response
{
    $entityManager->remove($author);
    $entityManager->flush();

    return $this->redirectToRoute('app_author_list');
}

// ------------------------
// Méthode pour éditer un auteur
// ------------------------
#[Route('/authors/edit/{id}', name: 'app_author_edit')]
public function edit(Request $request, Author $author, EntityManagerInterface $entityManager): Response
{
    $form = $this->createForm(AuthorType::class, $author);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $entityManager->flush();
        return $this->redirectToRoute('app_author_list');
    }

  return $this->render('author/edit.html.twig', [
    'form' => $form->createView(),
    'author' => $author,
]);

}

}
