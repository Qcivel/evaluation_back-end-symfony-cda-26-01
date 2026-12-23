<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\User;
use App\Entity\Category;
use App\Entity\Article;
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

        
        // Création des articles
        $article1 = new Article();
        $article1->setTitle('titre article 1');
        $article1->setContent('Contenu de l\'article 1');
        $article1->setCreatedAt(new \DateTimeImmutable('now'));
        $article1->setAuthor($admin);
        $article1->addCategory($category);
        $manager->persist($article1);
        
        
        $article2 = new Article();
        $article2->setTitle('titre article 2');
        $article2->setContent('Contenu de l\'article 2');
        $article2->setCreatedAt(new \DateTimeImmutable('-2 days'));
        $article2->setAuthor($admin);
        $article2->addCategory($category);
        $manager->persist($article2);
        
        $manager->flush();
    }
}
