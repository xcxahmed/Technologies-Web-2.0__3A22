<?php

namespace App\Controller;

use App\Entity\Book;
use App\Form\BookType;
use App\Repository\BookRepository; 
use App\Repository\AuthorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class BookController extends AbstractController
{
    #[Route('/book/add', name: 'book_add')]
    public function addBook(Request $request, EntityManagerInterface $em, AuthorRepository $authorRepo): Response
    {
        $book = new Book();

        // Create form
        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // ✅ Set published = true automatically
            $book->setPublished(true);

            // ✅ Get the selected author
            $author = $book->getAuthor();

            if ($author) {
                // increment nb_books of this author
                $author->setNbBooks($author->getNbBooks() + 1);
                $em->persist($author);
            }

            // ✅ Save the book
            $em->persist($book);
            $em->flush();

            // Redirect or success message
            $this->addFlash('success', 'Book added successfully!');
            return $this->redirectToRoute('book_add'); // you can change to 'book_list' later
        }

        return $this->render('book/add.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    #[Route('/books', name: 'book_list')]
    public function listBooks(BookRepository $bookRepository): Response
    {
        // Récupérer les livres publiés
        $books = $bookRepository->findBy(['published' => true]);

        // Compter les livres publiés et non publiés
        $countPublished = $bookRepository->count(['published' => true]);
        $countUnpublished = $bookRepository->count(['published' => false]);

        return $this->render('book/list.html.twig', [
            'books' => $books,
            'countPublished' => $countPublished,
            'countUnpublished' => $countUnpublished,
        ]);
    }
     #[Route('/book/edit/{id}', name: 'book_edit')]
    public function editBook(Request $request, Book $book, EntityManagerInterface $em)
    {
        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush(); // la modification est sauvegardée
            $this->addFlash('success', 'Book updated successfully!');
            return $this->redirectToRoute('book_list');
        }

        return $this->render('book/edit.html.twig', [
            'form' => $form->createView(),
            'book' => $book
        ]);
    }
    #[Route('/book/delete/{id}', name: 'book_delete')]
public function deleteBook(Book $book, EntityManagerInterface $em): Response
{
    if ($book) {
        $em->remove($book);
        $em->flush();
        $this->addFlash('success', 'Book deleted successfully!');
    } else {
        $this->addFlash('error', 'Book not found!');
    }

    return $this->redirectToRoute('book_list');
}
 #[Route('/author/delete-empty', name: 'author_delete_empty')]
    public function deleteEmptyAuthors(AuthorRepository $authorRepository, EntityManagerInterface $em): Response
    {
        // Récupérer tous les auteurs
        $authors = $authorRepository->findAll();

        $deletedCount = 0;

        foreach ($authors as $author) {
            // Vérifier si l'auteur n'a aucun livre
            if ($author->getNbBooks() === 0) {
                $em->remove($author);
                $deletedCount++;
            }
        }

        $em->flush(); // appliquer toutes les suppressions

        $this->addFlash('success', "$deletedCount author(s) deleted successfully.");

        return $this->redirectToRoute('author_list'); // rediriger vers la liste des auteurs
    }
}
