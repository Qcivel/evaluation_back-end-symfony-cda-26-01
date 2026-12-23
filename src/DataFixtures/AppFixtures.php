<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\User;
use App\Entity\Category;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher
    )
    {}
    public function load(ObjectManager $manager): void
    {
        // Création du compte admin
        $admin = new User();
        $admin->setUsername('admin');
        $admin->setEmail('admin@admin.com');
        $admin->setPassword($this->passwordHasher->hashPassword($admin, '123456789'));
        $admin->setRoles(['ROLE_ADMIN']);
        $manager->persist($admin);

        // Création des catégories

        $category = new Category;
        $category->setName('test');
        $manager->persist($category);

        $manager->flush();
    }
}
