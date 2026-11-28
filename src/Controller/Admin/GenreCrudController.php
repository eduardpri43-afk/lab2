<?php

namespace App\Controller\Admin;

use App\Entity\Genre;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class GenreCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Genre::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Жанр')
            ->setPageTitle(Crud::PAGE_NEW, 'Новий жанр')
            ->setPageTitle(Crud::PAGE_EDIT, fn ($e) => 'Редагування: '.$e)
            ->setEntityLabelInPlural('Жанри')
            ->setDefaultSort(['name' => 'ASC'])
            ->setSearchFields(['name', 'description']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield TextField::new('name', 'Назва');
        yield TextareaField::new('description', 'Опис')->hideOnIndex();
        // у списку показуємо скільки ігор у жанрі, у формі це поле не редагується
        yield AssociationField::new('games', 'Ігор')->hideOnForm();
    }
}
