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

final class PrivateController extends AbstractController
{
    #[Route('/private', name: 'private_index')]
    public function private_index(Request $request, ArticleRepository $ArticleRepository, CategorieRepository $CategorieRepository ): Response
        //Rôle : Afficher la home_page
        // Paramètres : aucun (sauf les paramètres symfony)
        // Retour : Aucun


    {
        $categories = $CategorieRepository->findAll();
        if ($this->getUser()) {
            // L'utilisateur est connecté
            $utilisateur = $this->getUser();
            $searchValue='%';

            // On remplace la liste des produits par la liste filtrée
            $pubArticles = $ArticleRepository->findByTextSearch($searchValue, true);
            $lastArticles = array_slice($pubArticles, 0, 4);
            $une = array_slice($pubArticles, 0, 1);


            if ($this->isGranted('ROLE_ADMIN')) {
                // L'utilisateur est connecté et est admin
                return $this->redirectToRoute("admin_index");
                
            }else{

                return $this->render('public/home_page.html.twig', [
                'last_articles' => $lastArticles,
                'une' => $une[0],
                'categories' => $categories,
            ]);
            }
        } else {
            // L'utilisateur n'est pas connecté
            // on retourne le contrôleur public page d'accueil

            return $this->redirectToRoute("public_index");
        }
        
    }


    #[Route('/private/articles', name: 'private_articles')]
    public function private_articles(Request $request, ArticleRepository $ArticleRepository, CategorieRepository $CategorieRepository ): Response
        //Rôle : Afficher la page article_list_page si l'utilisateur est connecté ou la home_page sinon
        // Paramètres : aucun (sauf les paramètres symfony)
        // Retour : Aucun


    {
        $categories = $CategorieRepository->findAll();
        if ($this->getUser()) {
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

            if ($this->isGranted('ROLE_ADMIN')) {
                // L'utilisateur est connecté et est admin
                return $this->redirectToRoute("admin_index");
                
            }else{

                return $this->render('public/article_list_page.html.twig', [
                'pub_articles' => $pubArticles,
                'categories' => $categories,
                "form" => $form->createView(),
            ]);
            }
        } else {
            // L'utilisateur n'est pas connecté
            // on retourne le contrôleur public page d'accueil

            return $this->redirectToRoute("public_index");
        }
        
    }



    #[Route('/private/user', name: 'private_user')]
    public function private_user(Request $request, ArticleRepository $ArticleRepository, CategorieRepository $CategorieRepository ): Response
        //Rôle : Afficher la page user_page si l'utilisateur est connecté ou la page admin_page si l'utilisateur connecté est admin, la home_page sinon
        // Paramètres : aucun (sauf les paramètres symfony)
        // Retour : Aucun


    {
        $categories = $CategorieRepository->findAll();
        if ($this->getUser()) {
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
            $pubArticles = $ArticleRepository->findByTextSearch($searchValue, true, $utilisateur->getId());
            $nonPubArticles = $ArticleRepository->findByTextSearch($searchValue, false, $utilisateur->getId());

            if ($this->isGranted('ROLE_ADMIN')) {
                // L'utilisateur est connecté et est admin
                return $this->redirectToRoute("admin_index");
                
                /*
                return $this->render('admin/admin_page.html.twig', [
                    'pub_articles' => $pubArticles,
                    'non_pub_articles' => $nonPubArticles,
                    "form" => $form->createView(),
                ]);
                */
            }else{

                return $this->render('private/user_page.html.twig', [
                'pub_articles' => $pubArticles,
                'non_pub_articles' => $nonPubArticles,
                'categories' => $categories,
                "form" => $form->createView(),
            ]);
            }
        } else {
            // L'utilisateur n'est pas connecté
            // on retourne le contrôleur public page d'accueil

            return $this->redirectToRoute("public_index");
        }
        
    }






    #[Route('/private/createArticle', name: 'private_createarticle')]
    public function createArticle(Request $request, EntityManagerInterface $em, ArticleRepository $ArticleRepository ): Response
        //Rôle : Afficher la page de création d'un article (article_creation_page) si l'utilisateur est connecté
        // Paramètres : aucun (sauf les paramètres symfony)
        // Retour : Aucun

    {
        
        if ($this->getUser()) {
            // L'utilisateur est connecté
            $utilisateur = $this->getUser();
            $article = new Article();

            // Création formulaire de création article
            $formArticle = $this->createForm(ArticleType::class, $article);
            $formArticle->handleRequest($request);

            // Vérifications du formulaire
            if ($formArticle->isSubmitted() && $formArticle->isValid()){
                // Si oui, on enregistre les données renseignées

                //Récupérer le fichier image
                $imageFile = $formArticle->get('imageFile')->getdata();
                

                if ($imageFile){
                    $newName = uniqid() . '.' . $imageFile->guessExtension();
                    $imageFile->move(
                        $this->getParameter('dossier_images'), //défini dans services.yaml
                        $newName
                    );
                    $article->setIllustration($newName);
                }
                // Date création = Date du jour
                $article->setDateCreation(new \DateTime());
                 // Date modification = Date du jour
                $article->setDateModification(new \DateTime());
                // Utilisateur connecté
                $article->setUtilisateur($this->getUser());

                //persist : dit à doctrine qu'il faut le mettre en base ajouter ou modifier suivant besoin
                $em->persist($article);
                //flush : éxécute les requêtes sql
                $em->flush();

                return $this->redirectToRoute("private_index");

            }else{
                return $this->render('private/article_creation_page.html.twig', [
                    'articleForm' => $formArticle->createView(),
                ]);
            }


            if ($this->isGranted('ROLE_ADMIN')) {
                // L'utilisateur est connecté et est admin
                return $this->render('admin/admin_page.html.twig', [
                    'pub_articles' => $pub_articles,
                    "form" => $form->createView(),
                ]);
            }else{
                return $this->render('private/user_page.html.twig', [
                'pub_articles' => $pubArticles,
                "form" => $form->createView(),
            ]);
            }
        } else {
            // L'utilisateur n'est pas connecté
            // on retourne la page d'accueil
            return $this->redirectToRoute("public_index");
        }
        
    }

    #[Route('/private/updateArticle/{id}', name: 'private_updateArticle')]
    public function updateArticle(Request $request, EntityManagerInterface $em, ArticleRepository $ArticleRepository, Article $article ): Response
        //Rôle : Afficher la page de création d'un article (article_creation_page) si l'utilisateur est connecté
        // Paramètres : id de l'article
        // Retour : Aucun

    {
        
        if ($this->getUser()) {
            // L'utilisateur est connecté
            $utilisateur = $this->getUser();

            // Création formulaire de création article
            $formArticle = $this->createForm(ArticleType::class, $article);
            $formArticle->handleRequest($request);

            // Vérifications du formulaire
            if ($formArticle->isSubmitted() && $formArticle->isValid()){
                // Si oui, on enregistre les données renseignées

                //Récupérer le fichier image
                $imageFile = $formArticle->get('imageFile')->getdata();

                if ($imageFile){
                    $newName = uniqid() . '.' . $imageFile->guessExtension();
                    $imageFile->move(
                        $this->getParameter('dossier_images'), //défini dans services.yaml
                        $newName
                    );
                    $article->setIllustration($newName);
                }

                // Date modification = Date du jour
                $article->setDateModification(new \DateTime());

                //persist : dit à doctrine qu'il faut le mettre en base ajouter ou modifier suivant besoin
                $em->persist($article);
                //flush : éxécute les requêtes sql
                $em->flush();

                return $this->redirectToRoute("private_index");

            }else{
                return $this->render('private/article_creation_page.html.twig', [
                    'articleForm' => $formArticle->createView(),
                ]);
            }


            if ($this->isGranted('ROLE_ADMIN')) {
                // L'utilisateur est connecté et est admin
                return $this->render('admin/admin_page.html.twig', [
                    'pub_articles' => $pub_articles,
                    "form" => $form->createView(),
                ]);
            }else{
                return $this->render('private/user_page.html.twig', [
                'pub_articles' => $pubArticles,
                "form" => $form->createView(),
            ]);
            }
        } else {
            // L'utilisateur n'est pas connecté
            // on retourne la page d'accueil
            return $this->redirectToRoute("public_index");
        }
        
    }


    #[Route('/private/article/{id}', name: 'private_article')]
    public function showArticle(Request $request, EntityManagerInterface $em, ArticleRepository $ArticleRepository, Article $article ): Response
        //Rôle : Afficher la page de détaille d'un article et la possibilité d'ajouter un commentaire si un utilisateur est connecté
        // Paramètres : id de l'article
        // Retour : Aucun

    {
        $commentaires = $article->getCommentaires();
        
        if ($this->getUser()) {
            // L'utilisateur est connecté
            $utilisateur = $this->getUser();
            $commentaire = new Commentaire();

            // Création formulaire de création commentaire
            $formCommentaire = $this->createForm(CommentaireType::class, $commentaire);
            $formCommentaire->handleRequest($request);

            // Vérifications du formulaire
            if ($formCommentaire->isSubmitted() && $formCommentaire->isValid()){
                // Si oui, on enregistre les données renseignées
                // Date du jour
                $commentaire->setDateCreation(new \DateTime());
                // Utilisateur connecté
                $commentaire->setUtilisateur($this->getUser());
                // article
                $commentaire->setArticle($article);
                //persist : dit à doctrine qu'il faut le mettre en base ajouter ou modifier suivant besoin
                $em->persist($commentaire);
                //flush : éxécute les requêtes sql
                $em->flush();

                return $this->redirectToRoute("private_article", ['id'=>$article->getId()]);

            }else{
                return $this->render('public/article_page.html.twig', [
                    'commentaireForm' => $formCommentaire->createView(),
                    'article' => $article,
                    'commentaires' => $commentaires,
                ]);
            }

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
