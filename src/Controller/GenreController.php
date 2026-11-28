<?php

namespace App\Controller;

use App\Repository\GenreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class GenreController extends AbstractController
{
    #[Route('/genres', name: 'genre_index', methods: ['GET'])]
    public function index(GenreRepository $genres): Response
    {
        return $this->render('genre/index.html.twig', [
            'rows' => $genres->findAllWithGamesCount(),
        ]);
    }

    // жанр і всі його ігри (OneToMany з боку жанру)
    #[Route('/genres/{id}', name: 'genre_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id, GenreRepository $genres): Response
    {
        $genre = $genres->find($id);
        if (!$genre) {
            throw $this->createNotFoundException("Жанру з id $id немає");
        }

        return $this->render('genre/show.html.twig', ['genre' => $genre]);
    }
}
