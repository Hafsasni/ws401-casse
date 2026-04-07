<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    #[Route('/admin-custom', name: 'app_admin_custom')]
    public function index(ProductRepository $productRepo, UserRepository $userRepo): Response
    {
        return $this->render('admin/index.html.twig', [
            'products' => $productRepo->findAll(),
            'users' => $userRepo->findAll(),
        ]);
    }

    #[Route('/admin/user/delete/{id}', name: 'admin_user_delete', methods: ['GET', 'POST'])]
    public function deleteUser(int $id, UserRepository $userRepo, EntityManagerInterface $em): Response
    {
        $user = $userRepo->find($id);

        if ($user) {
            // Optionnel : empêcher de se supprimer soi-même
            if ($user === $this->getUser()) {
                $this->addFlash('danger', 'Vous ne pouvez pas supprimer votre propre compte !');
                return $this->redirectToRoute('app_admin_custom');
            }

            $em->remove($user);
            $em->flush();
            $this->addFlash('success', 'L\'utilisateur a bien été supprimé.');
        }

        return $this->redirectToRoute('app_admin_custom');
    }

    #[Route('/admin/product/delete/{id}', name: 'admin_product_delete', methods: ['GET', 'POST'])]
    public function deleteProduct(int $id, ProductRepository $productRepo, EntityManagerInterface $em): Response
    {
        $product = $productRepo->find($id);

        if ($product) {
            $em->remove($product);
            $em->flush();
            $this->addFlash('success', 'Le produit a bien été supprimé.');
        }

        return $this->redirectToRoute('app_admin_custom');
    }
}