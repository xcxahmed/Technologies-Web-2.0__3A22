<?php

namespace App\Controller;
use App\Repository\AuthorRepository; // ✅ correct import

use App\Entity\Author;
use App\Form\AuthorType;
use Doctrine\ORM\EntityManagerInterface;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class AuthorController extends AbstractController
{
   /* #[Route('/authors', name: 'app_authors_list')]
    public function listAuthors(EntityManagerInterface $em): Response
    {
        $authors = $em->getRepository(Author::class)->findAll();

        return $this->render('author/list.html.twig', [
            'authors' => $authors,
        ]);
    }*/
               #[Route('/getall', name: 'app_get')]
public function getAllAuthor(AuthorRepository $authRepo): Response
{
    $authors = $authRepo->findAll();

    return $this->render('author/list.html.twig', [
        'authors' => $authors,
    ]);
}

    #[Route('/author/{id}', name: 'app_author_details', requirements: ['id' => '\d+'])]
    public function authorDetails(int $id, EntityManagerInterface $em): Response
    {
        $author = $em->getRepository(Author::class)->find($id);

        if (!$author) {
            throw $this->createNotFoundException('Auteur non trouvé.');
        }

        return $this->render('author/showAuthor.html.twig', [
            'author' => $author,
        ]);
    }

    #[Route('/author/add-static', name: 'app_author_add_static')]
    public function addAuthorStatic(EntityManagerInterface $em): Response
    {
        $author = new Author();
        $author->setUsername('JohnDoe');
        $author->setEmail('johndoe@example.com');

        $em->persist($author);
        $em->flush();

        return new Response('Auteur ajouté avec succès ! ID : ' . $author->getId());
    }
    //////////



    /////////////

    #[Route('/author/add', name: 'app_author_add')]
    public function addAuthor(Request $request, EntityManagerInterface $em): Response
    {
        $author = new Author();
        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($author);
            $em->flush();
            $this->addFlash('success', 'Auteur ajouté avec succès !');

            return $this->redirectToRoute('app_authors_list');
        }

        return $this->render('author/add.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    #[Route('/edit/{id}', name: 'author_edit')]
    public function editAuthor(Request $request, EntityManagerInterface $em, Author $author): Response
    {
        // Créer le formulaire avec les données existantes
        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Doctrine détecte automatiquement les changements
            $em->flush();

            $this->addFlash('success', 'Author updated successfully!');
            return $this->redirectToRoute('app_authors_list');
        }

        return $this->render('author/edit.html.twig', [
            'form' => $form->createView(),
            'author' => $author
        ]);
    }

    #[Route('/delete/{id}', name: 'author_delete')]
    public function deleteAuthor(Author $author, EntityManagerInterface $em): Response
    {
        $em->remove($author);
        $em->flush();
        return $this->redirectToRoute('app_authors_list');
    }




}
