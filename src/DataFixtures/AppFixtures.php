<?php

namespace App\DataFixtures;

use App\Entity\Game;
use App\Entity\Genre;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

// Стартові дані для каталогу: php bin/console doctrine:fixtures:load
class AppFixtures extends Fixture
{
    private const GENRES = [
        'RPG' => 'Рольові ігри: прокачка персонажа, квести, великий відкритий світ.',
        'Шутер' => 'Стрільба від першої або третьої особи.',
        'Стратегія' => 'Планування, ресурси, керування армією чи містом.',
        'Гонки' => 'Автосимулятори та аркадні перегони.',
        'Інді' => 'Невеликі студії, нестандартні ідеї.',
    ];

    // назва, розробник, рік, ціна (грн), рейтинг, жанр, опис
    private const GAMES = [
        ['The Witcher 3: Wild Hunt', 'CD Projekt Red', 2015, '399.00', 10, 'RPG', 'Геральт шукає Цірі у світі, де війна і чудовиська на кожному кроці.'],
        ['Cyberpunk 2077', 'CD Projekt Red', 2020, '1299.00', 8, 'RPG', 'Найт-Сіті, імпланти і чіп з чужою свідомістю в голові.'],
        ['Baldur\'s Gate 3', 'Larian Studios', 2023, '1499.00', 10, 'RPG', 'Покрокові бої за правилами D&D і купа рішень, які щось змінюють.'],
        ['Elden Ring', 'FromSoftware', 2022, '1599.00', 9, 'RPG', 'Складний відкритий світ від авторів Dark Souls.'],
        ['S.T.A.L.K.E.R. 2: Heart of Chornobyl', 'GSC Game World', 2024, '1199.00', 8, 'Шутер', 'Зона відчуження, аномалії, артефакти і сталкери.'],
        ['Metro Exodus', '4A Games', 2019, '599.00', 9, 'Шутер', 'Подорож потягом «Аврора» постапокаліптичною Росією.'],
        ['Counter-Strike 2', 'Valve', 2023, '0.00', 8, 'Шутер', 'Командний тактичний шутер, безкоштовний.'],
        ['DOOM Eternal', 'id Software', 2020, '799.00', 9, 'Шутер', 'Швидкі бої з демонами під важкий метал.'],
        ['Civilization VI', 'Firaxis Games', 2016, '899.00', 8, 'Стратегія', 'Ведеш цивілізацію від кам\'яного віку до космосу.'],
        ['Age of Empires IV', 'Relic Entertainment', 2021, '749.00', 8, 'Стратегія', 'Класична RTS про історичні цивілізації.'],
        ['Cossacks 3', 'GSC Game World', 2016, '299.00', 7, 'Стратегія', 'Масштабні битви XVII–XVIII століть, тисячі юнітів.'],
        ['Forza Horizon 5', 'Playground Games', 2021, '1399.00', 9, 'Гонки', 'Відкритий світ Мексики і сотні машин.'],
        ['Need for Speed: Most Wanted', 'Criterion Games', 2012, '199.00', 7, 'Гонки', 'Втечі від поліції в місті Fairhaven.'],
        ['Hollow Knight', 'Team Cherry', 2017, '279.00', 10, 'Інді', 'Метроідванія про лицаря-комаху в підземному королівстві.'],
        ['Stardew Valley', 'ConcernedApe', 2016, '229.00', 9, 'Інді', 'Ферма, рибалка і спокійне життя в селі.'],
        ['Hades', 'Supergiant Games', 2020, '419.00', 9, 'Інді', 'Рогалик про сина Аїда, який тікає з підземного світу.'],
    ];

    public function load(ObjectManager $manager): void
    {
        $genres = [];
        foreach (self::GENRES as $name => $description) {
            $genre = (new Genre())->setName($name)->setDescription($description);
            $manager->persist($genre);
            $genres[$name] = $genre;
        }

        foreach (self::GAMES as [$title, $developer, $year, $price, $rating, $genreName, $description]) {
            $game = (new Game())
                ->setTitle($title)
                ->setDeveloper($developer)
                ->setReleaseYear($year)
                ->setPrice($price)
                ->setRating($rating)
                ->setDescription($description);
            $genres[$genreName]->addGame($game);
            $manager->persist($game);
        }

        $manager->flush();
    }
}
