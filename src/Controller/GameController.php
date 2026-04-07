<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GameController extends AbstractController
{
    #[Route('/game', name: 'app_game')]
    public function index(): Response
    {
        // On définit le score du joueur
        $score = 150;

        return $this->render('game/index.html.twig', [
            'controller_name' => 'GameController',
            'score' => $score,
        ]);
    }
}
