<?php

class Article
{
    private $connexion;
    private $table = "Article";

    public function __construct($db)
    {
        $this->connexion = $db;
    }

    // Tous les articles
    public function getAll()
    {
        $sql = "SELECT
                    Article.id,
                    Article.titre,
                    Article.contenu,
                    Article.dateCreation,
                    Categorie.libelle
                FROM Article
                INNER JOIN Categorie
                ON Article.categorie = Categorie.id
                ORDER BY dateCreation DESC";

        $stmt = $this->connexion->prepare($sql);
        $stmt->execute();

        return $stmt;
    }

    // Un seul article

    public function getById($id)
    {
        $sql = "SELECT
                    Article.*,
                    Categorie.libelle
                FROM Article
                INNER JOIN Categorie
                ON Article.categorie=Categorie.id
                WHERE Article.id=?";

        $stmt = $this->connexion->prepare($sql);

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Ajouter

    public function ajouter($titre,$contenu,$categorie)
    {
        $sql="INSERT INTO Article
        (titre,contenu,categorie)

        VALUES(?,?,?)";

        $stmt=$this->connexion->prepare($sql);

        return $stmt->execute([
            $titre,
            $contenu,
            $categorie
        ]);
    }

    // Articles par catégorie

    public function getByCategorie($id)
    {

        $sql="SELECT
                Article.*,
                Categorie.libelle

                FROM Article

                INNER JOIN Categorie

                ON Article.categorie=Categorie.id

                WHERE categorie=?

                ORDER BY dateCreation DESC";

        $stmt=$this->connexion->prepare($sql);

        $stmt->execute([$id]);

        return $stmt;
    }

}