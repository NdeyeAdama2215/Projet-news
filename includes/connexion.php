<?php

$serveur = "localhost";
$utilisateur = "miabd_user";
$motdepasse = "passer";
$base = "mglsi_news";

$connexion = new mysqli(
    $serveur,
    $utilisateur,
    $motdepasse,
    $base
);

if ($connexion->connect_error) {
    die("Erreur de connexion : " . $connexion->connect_error);
}

$connexion->set_charset("utf8");