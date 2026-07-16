<?php


require_once "app/models/Database.php";
require_once "app/models/Article.php";
require_once "app/models/Categorie.php";

require_once "app/controllers/ArticleController.php";
require_once "app/controllers/CategorieController.php";

$controller = new ArticleController();

$action = $_GET["action"] ?? "index";

switch ($action)
{
    case "show":
        $controller->show($_GET["id"]);
        break;

    case "categorie":
        $controller->categorie($_GET["id"]);
        break;

    case "ajouter":
        $controller->ajouter();
        break;

    default:
        $controller->index();
        break;
}