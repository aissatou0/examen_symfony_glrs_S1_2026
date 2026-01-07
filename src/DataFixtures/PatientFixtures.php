<?php

namespace App\DataFixtures;

use App\Entity\Patient;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class PatientFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $data = [
            ['Diallo', 'Amadou', 'Dakar Plateau', '770000001'],
            ['Ndiaye', 'Aïcha', 'Parcelles Assainies', '770000002'],
            ['Sarr', 'Moussa', 'Guédiawaye', '770000003'],
            ['Fall', 'Khadija', 'Pikine', '770000004'],
            ['Ba', 'Ousmane', 'Almadies', '770000005'],
        ];

        foreach ($data as [$nom, $prenom, $adresse, $tel]) {
            $p = new Patient();
            $p->setNom($nom)
              ->setPrenom($prenom)
              ->setAdresse($adresse)
              ->setTelephone($tel);

            $manager->persist($p);
        }

        $manager->flush();
    }
}
