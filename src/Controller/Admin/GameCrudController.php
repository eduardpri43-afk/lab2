<?php

namespace App\Controller\Admin;

use App\Entity\Game;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\EntityFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\NumericFilter;

class GameCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Game::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Гра')
            ->setPageTitle(Crud::PAGE_NEW, 'Нова гра')
            ->setPageTitle(Crud::PAGE_EDIT, fn ($e) => 'Редагування: '.$e)
            ->setEntityLabelInPlural('Ігри')
            ->setDefaultSort(['title' => 'ASC'])
            ->setSearchFields(['title', 'developer', 'genre.name']);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(EntityFilter::new('genre', 'Жанр'))
            ->add(NumericFilter::new('releaseYear', 'Рік'))
            ->add(NumericFilter::new('price', 'Ціна'));
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield TextField::new('title', 'Назва');
        yield TextField::new('developer', 'Розробник');
        // ManyToOne: випадаючий список жанрів
        yield AssociationField::new('genre', 'Жанр');
        yield IntegerField::new('releaseYear', 'Рік виходу');
        yield NumberField::new('price', 'Ціна, грн')->setNumDecimals(2)->setStoredAsString();
        yield IntegerField::new('rating', 'Рейтинг (1–10)');
        yield TextareaField::new('description', 'Опис')->hideOnIndex();
    }
}
