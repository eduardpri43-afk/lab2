<?php

namespace App\Controller\Admin;

use App\Entity\Game;
use App\Entity\Genre;
use App\Repository\GameRepository;
use App\Repository\GenreRepository;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Attribute\IsGranted;

// /admin закритий двічі: access_control у security.yaml і цей атрибут
#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
#[IsGranted('ROLE_ADMIN')]
class DashboardController extends AbstractDashboardController
{
    public function __construct(
        private readonly GameRepository $games,
        private readonly GenreRepository $genres,
    ) {
    }

    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig', [
            'gamesCount' => $this->games->count([]),
            'genresCount' => $this->genres->count([]),
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Каталог ігор — адмінка');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Головна', 'fa fa-home');
        yield MenuItem::section('Каталог');
        yield MenuItem::linkToCrud('Жанри', 'fa fa-tags', Genre::class);
        yield MenuItem::linkToCrud('Ігри', 'fa fa-gamepad', Game::class);
        yield MenuItem::section();
        yield MenuItem::linkToRoute('Відкрити сайт', 'fa fa-globe', 'game_index');
    }
}
