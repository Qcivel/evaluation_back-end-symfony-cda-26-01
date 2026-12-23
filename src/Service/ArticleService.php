<?php

namespace App\Service;


use App\Entity\Article;
use App\Entity\User;
use App\Repository\ArticleRepository;
use Doctrine\ORM\EntityManagerInterface;

class ArticleService
{
    public function __construct(
        private ArticleRepository $articleRepository,
        private EntityManagerInterface $em
    ){}
    
    public function getArticle(): array
    {
        return $this->articleRepository->findBy([], ['createdAt' => 'DESC']);
    }

    public function getArticleById(int $id): ?Article
    {
        return $this->articleRepository->find($id);
    }

    public function getArticleByCategory(string $category) : array
    {
        return $this->articleRepository->findByCategory($category);
    }

    public function create(Article $article, User $author): void
    {
        $article->setAuthor($author);
        $article->setCreatedAt(new \DateTimeImmutable('now'));
        $this->em->persist($article);
        $this->em->flush();
    }

    public function saveArticle(Article $article): void
    {
        $this->em->persist($article);
        $this->em->flush();
    }

    public function getArticleByAuthor(User $author): array
    {
        return $this->articleRepository->findByAuthor($author);
    }

    public function deleteaRTICLE(Article $article): void
    {
        
            $this->em->remove($article);
            $this->em->flush();
        
    }

    public function editArticle(): string 
    {
        $this->em->flush();

        return "L\'article a été modifié ";
    }

}