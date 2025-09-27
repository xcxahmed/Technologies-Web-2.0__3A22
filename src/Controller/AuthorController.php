<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class AuthorController extends AbstractController
{
    private $authors = [
        [
            'id' => 1,
            'username' => 'Victor Hugo',
            'picture' => '/images/Victor-Hugo.jpg',
            'email' => 'victor.hugo@gmail.com',
            'nb_books' => 100
        ],
        [
            'id' => 2,
            'username' => 'William Shakespeare',
            'picture' => '/images/william-shakespeare.jpg',
            'email' => 'william.shakespeare@gmail.com',
            'nb_books' => 200
        ],
        [
            'id' => 3,
            'username' => 'Taha Hussein',
            'picture' => '/images/Taha-Hussein.jpg',
            'email' => 'taha.hussein@gmail.com',
            'nb_books' => 300
        ],
    ];

    // List of authors (only names)
    #[Route('/authors', name: 'app_authors_list')]
    public function listAuthors(): Response
    {
        return $this->render('author/list.html.twig', [
            'authors' => $this->authors,
        ]);
    }

    // Details of a single author
    #[Route('/author/{id}', name: 'app_author_details')]
    public function authorDetails(int $id): Response
    {
        $author = null;
        foreach ($this->authors as $a) {
            if ($a['id'] === $id) {
                $author = $a;
                break;
            }
        }

        if (!$author) {
            throw $this->createNotFoundException('Auteur non trouvé.');
        }

        return $this->render('author/showAuthor.html.twig', [
            'author' => $author,
        ]);
    }
}
