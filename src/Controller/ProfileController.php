<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class ProfileController extends AbstractController
{
    #[Route('/profile', name: 'app_profile')]
    #[IsGranted('ROLE_USER')]
    public function index(): Response
    {
        // On récupère l'utilisateur actuellement connecté
        $user = $this->getUser();

        return $this->render('profile/index.html.twig', [
            'user' => $user,
            'products' => $user->getProducts(), // Récupère la liste de ses dons
        ]);
    }
}