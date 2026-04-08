<?php

namespace App\DataFixtures;

use App\Entity\Tribu;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // --- CRÉATION DU PREMIER FRIGO ---
        $tribu1 = new Tribu();
        $tribu1->setNom("Frigo Coloc");
        $tribu1->setPassword("1234"); // C'est le mdp qu'on testera
        $tribu1->setCodeInvitation("COLOC-2026"); // Pour éviter l'erreur SQL
        $manager->persist($tribu1);

        // --- CRÉATION DU DEUXIÈME FRIGO ---
        $tribu2 = new Tribu();
        $tribu2->setNom("Frigo Bureau");
        $tribu2->setPassword("azerty"); // Deuxième mdp
        $tribu2->setCodeInvitation("BUREAU-2026"); // Pour éviter l'erreur SQL
        $manager->persist($tribu2);

        // On envoie tout en base de données
        $manager->flush();
    }
}