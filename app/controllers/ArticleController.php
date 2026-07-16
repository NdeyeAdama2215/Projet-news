<?php

class ArticleController
{
    private $article;
    private $categorie;

    public function __construct()
    {
        $database = new Database();
        $db = $database->connect();

        $this->article = new Article($db);
        $this->categorie = new Categorie($db);
    }

    // Page d'accueil
    public function index()
    {
        $articles = $this->article->getAll();
        $categories = $this->categorie->getAll();

        include "app/views/articles/index.php";
    }

    // Afficher un article
    public function show($id)
    {
        $article = $this->article->getById($id);
        $categories = $this->categorie->getAll();

        include "app/views/articles/show.php";
    }

    // Articles par catégorie
    public function categorie($id)
    {
        $articles = $this->article->getByCategorie($id);
        $categories = $this->categorie->getAll();

        include "app/views/categories/index.php";
    }

    // Ajouter un article
    public function ajouter()
    {
        if(isset($_POST["ajouter"]))
        {
            $titre = $_POST["titre"];
            $contenu = $_POST["contenu"];
            $categorie = $_POST["categorie"];

            $this->article->ajouter($titre, $contenu, $categorie);

            header("Location: index.php");
            exit();
        }

        $categories = $this->categorie->getAll();

        include "app/views/admin/ajouter.php";
    }
}