<?php

namespace App\Controller;

use App\Repository\GameRepository;
use App\Repository\GenreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class GameController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function home(): Response
    {
        return $this->redirectToRoute('game_index');
    }

    // список ігор + пошук (?q=) + фільтр по жанру (?genre=) + сортування (?sort=)
    #[Route('/games', name: 'game_index', methods: ['GET'])]
    public function index(Request $request, GameRepository $games, GenreRepository $genres): Response
    {
        $q = $request->query->getString('q');
        $genreId = $request->query->getInt('genre') ?: null;
        $sort = $request->query->getString('sort', 'title');

        return $this->render('game/index.html.twig', [
            'games' => $games->search($q, $genreId, $sort),
            'genres' => $genres->findBy([], ['name' => 'ASC']),
            'q' => $q,
            'genreId' => $genreId,
            'sort' => $sort,
        ]);
    }

    // сторінка однієї гри, id береться прямо з URL: /games/5
    #[Route('/games/{id}', name: 'game_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id, GameRepository $games): Response
    {
        $game = $games->find($id);
        if (!$game) {
            throw $this->createNotFoundException("Гри з id $id немає");
        }

        return $this->render('game/show.html.twig', ['game' => $game]);
    }
}
