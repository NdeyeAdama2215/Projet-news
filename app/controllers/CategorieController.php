<?php

class CategorieController
{
    private $categorie;

    public function __construct()
    {
        $database = new Database();
        $db = $database->connect();

        $this->categorie = new Categorie($db);
    }

    public function index()
    {
        $categories = $this->categorie->getAll();

        return $categories;
    }
}