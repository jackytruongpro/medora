<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\MedicalAct;

class MedicalActFixture extends Fixture
{
public function load(ObjectManager $manager): void
{
    // Créer quelques actes médicaux de test
    $acts = [
        ['Consultation généraliste', 'MG', 25.00, 0.70],
        ['Consultation spécialiste', 'SP', 30.00, 0.70], 
        ['Soin dentaire simple', 'SD', 23.80, 0.70],
    ];

    foreach ($acts as [$label, $code, $base, $rate]) {
        $act = new MedicalAct();
        $act->setLabel($label);
        $act->setCode($code);
        $act->setReimbursementBase($base);
        $act->setReimbursementRate($rate);
        $manager->persist($act);
    }
    
    $manager->flush();
}
}
