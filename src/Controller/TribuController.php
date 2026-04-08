<?php

namespace App\Controller;

use App\Entity\Tribu;
use App\Repository\TribuRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TribuController extends AbstractController
{
    #[Route('/choisir-frigo', name: 'app_tribu_liste')]
    public function liste(TribuRepository $repo): Response
    {
        return $this->render('tribu/liste.html.twig', [
            'tribus' => $repo->findAll()
        ]);
    }

    #[Route('/acceder-frigo/{id}', name: 'app_tribu_verif', methods: ['POST'])]
    public function verif(Tribu $tribu, Request $request): Response
    {
        $mdpSaisi = $request->request->get('password_frigo');

        if ($tribu->getPassword() === $mdpSaisi) {
            $request->getSession()->set('frigo_autorise', $tribu->getId());
            return $this->redirectToRoute('app_product_index');
        }

        $this->addFlash('danger', 'Code incorrect !');
        return $this->redirectToRoute('app_tribu_liste');
    }
}