<?php

include("../includes/connexion.php");

if(isset($_POST["ajouter"])){

$titre=$_POST["titre"];
$contenu=$_POST["contenu"];
$categorie=$_POST["categorie"];

$sql="INSERT INTO Article
(titre,contenu,categorie)

VALUES

('$titre','$contenu',$categorie)";

$connexion->query($sql);

header("Location: ../index.php");

}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Ajouter un article</title>

</head>

<body>

<form method="POST">

Titre

<br>

<input
type="text"
name="titre"
required>

<br><br>

Contenu

<br>

<textarea
name="contenu"
rows="10"
cols="60"
required></textarea>

<br><br>

Catégorie

<br>

<select
name="categorie">

<option value="1">Sport</option>

<option value="2">Santé</option>

<option value="3">Education</option>

<option value="4">Politique</option>

</select>

<br><br>

<input
type="submit"
name="ajouter"
value="Ajouter">

</form>

</body>

</html>