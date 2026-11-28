<?php

namespace App\Repository;

use App\Entity\Game;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Game> */
class GameRepository extends ServiceEntityRepository
{
    public const SORTS = [
        'title' => 'gm.title',
        'year' => 'gm.releaseYear',
        'price' => 'gm.price',
        'rating' => 'gm.rating',
    ];

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Game::class);
    }

    /**
     * Пошук і фільтр через QueryBuilder.
     * $q шукає по назві і розробнику, $genreId фільтрує по жанру.
     *
     * @return Game[]
     */
    public function search(?string $q = null, ?int $genreId = null, string $sort = 'title'): array
    {
        $qb = $this->createQueryBuilder('gm')
            // одразу тягнемо жанр, щоб не було окремого запиту на кожну гру
            ->addSelect('g')
            ->join('gm.genre', 'g');

        $q = trim((string) $q);
        if ('' !== $q) {
            $qb->andWhere('LOWER(gm.title) LIKE :q OR LOWER(gm.developer) LIKE :q')
                ->setParameter('q', '%'.mb_strtolower($q).'%');
        }

        if (null !== $genreId) {
            $qb->andWhere('g.id = :genreId')
                ->setParameter('genreId', $genreId);
        }

        // сортування беремо тільки з білого списку, щоб не підсунули щось своє
        $field = self::SORTS[$sort] ?? self::SORTS['title'];
        $direction = 'title' === $sort ? 'ASC' : 'DESC';
        $qb->orderBy($field, $direction)->addOrderBy('gm.title', 'ASC');

        return $qb->getQuery()->getResult();
    }
}
