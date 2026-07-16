<?php

class Categorie
{

    private $connexion;

    public function __construct($db)
    {
        $this->connexion=$db;
    }

    //Toutes les catégories

    public function getAll()
    {

        $sql="SELECT * FROM Categorie";

        $stmt=$this->connexion->prepare($sql);

        $stmt->execute();

        return $stmt;
    }

}