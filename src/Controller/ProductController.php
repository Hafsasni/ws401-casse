<?php

namespace App\Controller;

use App\Entity\Product;
use App\Form\ProductType;
use App\Repository\ProductRepository;
use App\Repository\TribuRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/product')]
class ProductController extends AbstractController
{
    /**
     * LISTE LES PRODUITS DU FRIGO OUVERT
     */
    #[Route('', name: 'app_product_index', methods: ['GET'])]
    public function index(ProductRepository $productRepository, Request $request, TribuRepository $tribuRepo): Response
    {
        // 1. VERIFICATION : Si aucun frigo n'est ouvert en session, on dégage !
        $frigoId = $request->getSession()->get('frigo_autorise');

        if (!$frigoId) {
            $this->addFlash('danger', '⚠️ Accès refusé : Veuillez d\'abord déverrouiller un frigo.');
            return $this->redirectToRoute('app_tribu_liste');
        }

        // 2. FILTRE : On ne récupère que les produits qui appartiennent à ce frigo
        $products = $productRepository->findBy(['tribu' => $frigoId]);
        $frigoActuel = $tribuRepo->find($frigoId);

        return $this->render('product/index.html.twig', [
            'products' => $products,
            'frigo' => $frigoActuel
        ]);
    }

    /**
     * CRÉER UN NOUVEAU PRODUIT DANS CE FRIGO
     */
    #[Route('/new', name: 'app_product_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, EntityManagerInterface $entityManager, TribuRepository $tribuRepo): Response
    {
        // On vérifie aussi ici pour la sécurité
        $frigoId = $request->getSession()->get('frigo_autorise');
        if (!$frigoId) {
            return $this->redirectToRoute('app_tribu_liste');
        }

        $product = new Product();
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // On lie le produit à l'utilisateur ET au frigo actuellement ouvert
            $product->setUser($this->getUser());
            $product->setTribu($tribuRepo->find($frigoId));

            $entityManager->persist($product);
            $entityManager->flush();

            $this->addFlash('success', 'Produit ajouté au frigo !');
            return $this->redirectToRoute('app_product_index');
        }

        return $this->render('product/new.html.twig', [
            'product' => $product,
            'form' => $form->createView(),
        ]);
    }

    /**
     * VOIR UN PRODUIT SEUL
     */
    #[Route('/{id}', name: 'app_product_show', methods: ['GET'])]
    public function show(Product $product): Response
    {
        return $this->render('product/show.html.twig', [
            'product' => $product,
        ]);
    }

    /**
     * MODIFIER UN PRODUIT
     */
    #[Route('/{id}/edit', name: 'app_product_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function edit(Request $request, Product $product, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Produit mis à jour !');
            return $this->redirectToRoute('app_product_index');
        }

        return $this->render('product/edit.html.twig', [
            'product' => $product,
            'form' => $form->createView(),
        ]);
    }

    /**
     * SUPPRIMER UN PRODUIT
     */
    #[Route('/{id}/delete', name: 'app_product_delete', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function delete(Request $request, Product $product, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$product->getId(), $request->request->get('_token'))) {
            $entityManager->remove($product);
            $entityManager->flush();
            $this->addFlash('danger', 'Produit supprimé.');
        }

        return $this->redirectToRoute('app_product_index');
    }
}