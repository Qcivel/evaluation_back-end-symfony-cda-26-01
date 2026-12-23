<?php

namespace App\Service;


use App\Entity\Article;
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

}