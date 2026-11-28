<?php

namespace App\Repository;

use App\Entity\Genre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Genre> */
class GenreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Genre::class);
    }

    /**
     * Жанри разом з кількістю ігор у кожному.
     *
     * @return list<array{genre: Genre, gamesCount: int}>
     */
    public function findAllWithGamesCount(): array
    {
        $rows = $this->createQueryBuilder('g')
            ->select('g AS genre', 'COUNT(gm.id) AS gamesCount')
            ->leftJoin('g.games', 'gm')
            ->groupBy('g.id')
            ->orderBy('g.name', 'ASC')
            ->getQuery()
            ->getResult();

        // COUNT з БД приходить рядком, переводимо в int
        return array_map(
            fn (array $row) => ['genre' => $row['genre'], 'gamesCount' => (int) $row['gamesCount']],
            $rows
        );
    }
}
