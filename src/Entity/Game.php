<?php

namespace App\Entity;

use App\Repository\GameRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: GameRepository::class)]
class Game
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: 'Вкажи назву гри')]
    #[Assert\Length(max: 150)]
    private ?string $title = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Вкажи розробника')]
    #[Assert\Length(max: 100)]
    private ?string $developer = null;

    #[ORM\Column]
    #[Assert\NotNull]
    #[Assert\Range(min: 1970, max: 2035, notInRangeMessage: 'Рік має бути між {{ min }} і {{ max }}')]
    private ?int $releaseYear = null;

    // ціна в гривнях, decimal щоб не було похибок як з float
    #[ORM\Column(type: Types::DECIMAL, precision: 8, scale: 2)]
    #[Assert\NotNull]
    #[Assert\PositiveOrZero(message: 'Ціна не може бути відʼємною')]
    private ?string $price = null;

    #[ORM\Column(nullable: true)]
    #[Assert\Range(min: 1, max: 10)]
    private ?int $rating = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 3000)]
    private ?string $description = null;

    #[ORM\ManyToOne(inversedBy: 'games')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Обери жанр')]
    private ?Genre $genre = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getDeveloper(): ?string
    {
        return $this->developer;
    }

    public function setDeveloper(?string $developer): static
    {
        $this->developer = $developer;

        return $this;
    }

    public function getReleaseYear(): ?int
    {
        return $this->releaseYear;
    }

    public function setReleaseYear(?int $releaseYear): static
    {
        $this->releaseYear = $releaseYear;

        return $this;
    }

    public function getPrice(): ?string
    {
        return $this->price;
    }

    // форма адмінки може віддати float, тому приводимо до рядка
    public function setPrice(string|float|int|null $price): static
    {
        $this->price = null === $price ? null : (string) $price;

        return $this;
    }

    public function getRating(): ?int
    {
        return $this->rating;
    }

    public function setRating(?int $rating): static
    {
        $this->rating = $rating;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getGenre(): ?Genre
    {
        return $this->genre;
    }

    public function setGenre(?Genre $genre): static
    {
        $this->genre = $genre;

        return $this;
    }

    public function __toString(): string
    {
        return (string) $this->title;
    }
}
