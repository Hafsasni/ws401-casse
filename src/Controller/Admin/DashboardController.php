<?php

namespace App\Controller\Admin;

use App\Entity\Product;
use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractDashboardController
{
    #[Route('/admin', name: 'admin')]
    public function index(): Response
    {
        // On affiche simplement la page de bienvenue d'EasyAdmin
        // Cela évite l'erreur de redirection "null variable"
        return $this->render('@EasyAdmin/page/content.html.twig');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('RE-SAVE');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Tableau de bord', 'fa fa-home');

        yield MenuItem::section('Gestion');
        yield MenuItem::linkToCrud('Produits', 'fas fa-utensils', Product::class);
        yield MenuItem::linkToCrud('Membres', 'fas fa-user', User::class);

        yield MenuItem::section('Retour');
        yield MenuItem::linkToRoute('Quitter l\'admin', 'fas fa-arrow-left', 'app_product_index');
    }
}