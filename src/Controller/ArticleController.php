<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\ArticleService;

final class ArticleController extends AbstractController
{

    public function __construct(
        private readonly ArticleService $articleService
    )
    {}
    #[Route('/article', name: 'app_article')]
    public function showAllArticle(): Response
    {
        $article = $this->articleService->getArticle();

        return $this->render('article/show_all_article.html.twig', [
            'articles' => $article
        ]);
    }

    #[Route(path: '/article/{id}', requirements: ['id' => '\d+'], name: 'app_article_id')]
    public function showArticleById(int $id)
    {
        $article = $this->articleService->getArticleById($id);
        if (!$article){
            throw $this->createNotFoundException('L\article n\'existe pas');
        }
        return $this->render('article/show_article_by_id.html.twig', [
            'article' => $article
        ]);
    }

    #[Route(path: '/article/category/{category}', name: 'app_article_category')]
    public function showArticleByCategory(string $category): Response
    {
        $articles = $this->articleService->getArticleByCategory($category);
        return $this->render('article/show_all_article.html.twig', [
            "articles" => $articles
        ]);
    }
}
