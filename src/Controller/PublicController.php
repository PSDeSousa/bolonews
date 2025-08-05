<?php

namespace App\Controller;

use App\Entity\Article;
use App\Form\ArticleType;
use App\Entity\Commentaire;
use App\Form\CommentaireType;
use App\Form\ArticleSearchType;
use App\Repository\ArticleRepository;
use App\Repository\CategorieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class PublicController extends AbstractController
{
    #[Route('/public', name: 'public_index')]
    public function public_index(Request $request, ArticleRepository $ArticleRepository, CategorieRepository $CategorieRepository ): Response
        //Rôle : Afficher la home_page
        // Paramètres : aucun (sauf les paramètres symfony)
        // Retour : Aucun


    {
        $categories = $CategorieRepository->findAll();
        $searchValue='%';

        // On remplace la liste des produits par la liste filtrée
        $pubArticles = $ArticleRepository->findByTextSearch($searchValue, true);
        $lastArticles = array_slice($pubArticles, 0, 4);
        $une = array_slice($pubArticles, 0, 1);
    if ($this->getUser()) {
            // L'utilisateur est connecté
            $utilisateur = $this->getUser();

            if ($this->isGranted('ROLE_ADMIN')) {
                // L'utilisateur est connecté et est admin
                return $this->redirectToRoute("admin_index");
                
            }else{

                return $this->redirectToRoute("private_index");
            }
        } else {
            // L'utilisateur n'est pas connecté
            // on retourne le contrôleur public page d'accueil
            return $this->render('public/home_page.html.twig', [
                'last_articles' => $lastArticles,
                'une' => $une[0],
                'categories' => $categories,
            ]);

        }
        
    }


    #[Route('/public/articles', name: 'public_articles')]
    public function public_articles(Request $request, ArticleRepository $ArticleRepository, CategorieRepository $CategorieRepository ): Response
        //Rôle : Afficher la page article_list_page si l'utilisateur est connecté ou la home_page sinon
        // Paramètres : aucun (sauf les paramètres symfony)
        // Retour : Aucun


    {
        $categories = $CategorieRepository->findAll();
        if ($this->getUser()) {
            if ($this->isGranted('ROLE_ADMIN')) {
                // L'utilisateur est connecté et est admin
                return $this->redirectToRoute("admin_index");
                
            }else{
                return $this->redirectToRoute("private_index");

            }
        } else {
            // L'utilisateur est connecté
            $utilisateur = $this->getUser();

            // Création formulaire de recherche
            $form = $this->createForm(ArticleSearchType::class);
            $form->handleRequest($request);
            $searchValue='%';

            // Vérifications du formulaire
            if ($form->isSubmitted() && $form->isValid()){
                // Si oui, on récupère le champ recherche
                $searchValue = $form->get('recherche')->getData();

            }  
            // On remplace la liste des produits par la liste filtrée
            $pubArticles = $ArticleRepository->findByTextSearch($searchValue, true);

            // L'utilisateur n'est pas connecté
            // on retourne le contrôleur public page d'accueil

            return $this->render('public/article_list_page.html.twig', [
                'pub_articles' => $pubArticles,
                'categories' => $categories,
                "form" => $form->createView(),
            ]);
        }
        
    }



    #[Route('/public/article/{id}', name: 'public_article')]
    public function showArticle(Request $request, EntityManagerInterface $em, ArticleRepository $ArticleRepository, Article $article ): Response
        //Rôle : Afficher la page de détaille d'un article et la possibilité d'ajouter un commentaire si un utilisateur est connecté
        // Paramètres : id de l'article
        // Retour : Aucun

    {
        $commentaires = $article->getCommentaires();
        
        if ($this->getUser()) {
            // L'utilisateur est connecté
            $utilisateur = $this->getUser();


                return $this->redirectToRoute("private_article");

        } else {
            // L'utilisateur n'est pas connecté
            // on retourne la page d'accueil
            return $this->render('public/article_page.html.twig',[
                    'article' => $article,
                    'commentaires' => $commentaires,
                ]);
        }
        
    }

}