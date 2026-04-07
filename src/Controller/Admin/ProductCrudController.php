<?php

namespace App\Controller\Admin;

use App\Entity\Product;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class ProductCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Product::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            // ID caché ou affiché seulement sur la liste
            IdField::new('id')->hideOnForm(),

            // Nom du produit avec traduction
            TextField::new('name', 'Nom du produit / Product Name'),

            // Description
            TextEditorField::new('description', 'Description'),

            // Prix (NumberField est plus simple si tu n'as pas configuré de devise précise)
            NumberField::new('price', 'Prix / Price'),

            // Relation avec l'utilisateur (celui qui possède le frigo)
            AssociationField::new('user', 'Propriétaire / Owner')
                ->setRequired(true),
        ];
    }
}
