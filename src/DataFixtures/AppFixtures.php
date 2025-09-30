<?php

namespace App\DataFixtures;

use App\Entity\Month;
use App\Entity\Conseil;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $hasher;

    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }

    public function load(ObjectManager $manager): void
    {
        // 1. Admin User
        $admin = new User();
        $admin->setEmail('admin@example.com');
        $admin->setCity('Paris');
        $admin->setPassword($this->hasher->hashPassword($admin, 'password'));
        $admin->setRoles(['ROLE_ADMIN']);
        $manager->persist($admin);

        // 2. Mois
        $monthsData = [
            1 => 'Janvier',
            2 => 'Février',
            3 => 'Mars',
            4 => 'Avril',
            5 => 'Mai',
            6 => 'Juin',
            7 => 'Juillet',
            8 => 'Août',
            9 => 'Septembre',
            10 => 'Octobre',
            11 => 'Novembre',
            12 => 'Décembre',
        ];

        $months = [];
        foreach ($monthsData as $id => $name) {
            $month = new Month();
            $month->setId($id);
            $month->setName($name);
            $manager->persist($month);
            $months[$id] = $month;
        }

        // 3. Conseils
        $conseil1 = new Conseil();
        $conseil1->setContent('Plantez les graines de tomates en Mars.');
        $conseil1->addMonth($months[3]);
        $manager->persist($conseil1);

        $conseil2 = new Conseil();
        $conseil2->setContent('Arrosez régulièrement en Juillet et Août.');
        $conseil2->addMonth($months[7]);
        $conseil2->addMonth($months[8]);
        $manager->persist($conseil2);

        $conseil3 = new Conseil();
        $conseil3->setContent('Protégez les plantes du gel en Décembre.');
        $conseil3->addMonth($months[12]);
        $manager->persist($conseil3);

        // Flush tout
        $manager->flush();
    }
}
