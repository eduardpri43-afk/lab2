<?php

namespace App\Controller;

use App\Entity\Game;
use App\Entity\Genre;
use App\Repository\GameRepository;
use App\Repository\GenreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

// JSON API, його читає Python-клієнт з папки client/
#[Route('/api', name: 'api_')]
class ApiController extends AbstractController
{
    #[Route('/genres', name: 'genres', methods: ['GET'])]
    public function genres(GenreRepository $genres): JsonResponse
    {
        $data = array_map(
            fn (array $row) => $this->genreToArray($row['genre']) + ['gamesCount' => $row['gamesCount']],
            $genres->findAllWithGamesCount()
        );

        return $this->jsonUtf8($data);
    }

    #[Route('/genres/{id}', name: 'genre', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function genre(int $id, GenreRepository $genres): JsonResponse
    {
        $genre = $genres->find($id);
        if (!$genre) {
            return $this->jsonUtf8(['error' => "Жанру з id $id немає"], 404);
        }

        $data = $this->genreToArray($genre);
        $data['games'] = array_map(fn (Game $g) => $this->gameToArray($g, false), $genre->getGames()->toArray());

        return $this->jsonUtf8($data);
    }

    // ті самі параметри, що й на сайті: ?q=...&genre=...&sort=...
    #[Route('/games', name: 'games', methods: ['GET'])]
    public function games(Request $request, GameRepository $games): JsonResponse
    {
        $list = $games->search(
            $request->query->getString('q'),
            $request->query->getInt('genre') ?: null,
            $request->query->getString('sort', 'title'),
        );

        return $this->jsonUtf8(array_map(fn (Game $g) => $this->gameToArray($g), $list));
    }

    #[Route('/games/{id}', name: 'game', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function game(int $id, GameRepository $games): JsonResponse
    {
        $game = $games->find($id);
        if (!$game) {
            return $this->jsonUtf8(['error' => "Гри з id $id немає"], 404);
        }

        return $this->jsonUtf8($this->gameToArray($game));
    }

    private function genreToArray(Genre $genre): array
    {
        return [
            'id' => $genre->getId(),
            'name' => $genre->getName(),
            'description' => $genre->getDescription(),
        ];
    }

    private function gameToArray(Game $game, bool $withGenre = true): array
    {
        $data = [
            'id' => $game->getId(),
            'title' => $game->getTitle(),
            'developer' => $game->getDeveloper(),
            'releaseYear' => $game->getReleaseYear(),
            'price' => (float) $game->getPrice(),
            'rating' => $game->getRating(),
            'description' => $game->getDescription(),
        ];

        if ($withGenre) {
            $data['genre'] = ['id' => $game->getGenre()->getId(), 'name' => $game->getGenre()->getName()];
        }

        return $data;
    }

    // щоб кирилиця йшла нормальними літерами, а не РП...
    private function jsonUtf8(array $data, int $status = 200): JsonResponse
    {
        $response = new JsonResponse($data, $status);
        $response->setEncodingOptions(JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        return $response;
    }
}
