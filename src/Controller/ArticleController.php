<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Service\ArticleService;
use App\Form\ArticleType;
use App\Entity\Article;
use App\Entity\User; 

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

    #[Route(path: '/article/new', name: 'app_article_new')]
    #[IsGranted('ROLE_USER', message: 'Vous n\'êtes pas autorisé  à accéder à la page')]
    public function new(Request $request): Response
    {
        $article = new Article();

        $form = $this->createForm(ArticleType::class, $article);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $this->articleService->create($article, $this->getUser());

            $this->addFlash('success', 'L\'article ' . $article->getTitle() . ' a été ajouté');

            return $this->redirectToRoute('app_article_new');
        }

        return $this->render('article/article_form.html.twig', [
            'form' => $form
        ]);
    }

    #[Route(path: '/article/myArticle', name: 'app_article_myArticle')]
    #[IsGranted('ROLE_USER', message: 'Vous n\'êtes pas autorisé  à accéder à la page')]
    public function myArticles()
    {
        $articles = $this->articleService->getArticleByAuthor($this->getUser());

        return $this->render('article/my_articles.html.twig', [
            "articles" => $articles
        ]);
    }

    #[Route(path: '/article/{id}/edit', name: 'app_article_edit')]
    #[IsGranted('ARTICLE_EDIT', subject:'article', message: 'Vous n\'êtes pas autorisé cette modifier un article')]
    public function edit(Request $request, Article $article)
    {
        

        if (!$article) {
            throw $this->createNotFoundException('Le l\'article n\'existe pas');
        }

        $form = $this->createForm(ArticleType::class, $article);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $msg = $this->articleService->editArticle($article);
            $this->addFlash('success', $msg);

            return $this->redirectToRoute('app_article_myArticle');
        }

        return $this->render('article/article_form.html.twig', [
            'form' => $form
        ]);
    }

    #[Route(path: '/article/{id}/delete', name: 'app_article_delete', methods: ["POST"])]
    #[IsGranted('ARTICLE_DELETE',subject:'article', message: 'Vous n\'êtes pas autorisé')]
    public function delete(Request $request, Article $article): Response
    {
        
        if (!$article) {
            throw $this->createNotFoundException('Le l\'article n\'existe pas');
        }
        $token = $request->request->getString('_token');

        if (!$this->isCsrfTokenValid('delete' . $article->getId(), $token)) {
            $this->addFlash('notice', 'Action non autorisée.');
            return $this->redirectToRoute('app_article');
        }
        
        $this->articleService->deleteArticle($article);

        $this->addFlash('success', 'L\'article'  . $article->getTitle() . ' a été supprimé');

        return $this->redirectToRoute('app_article_myArticle');
    }

}
