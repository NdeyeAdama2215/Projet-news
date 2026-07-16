<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <title>Actualités au Sénégal</title>

    <link rel="stylesheet" href="css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>

<header>

    <h1> Actualités au Sénégal</h1>

    <nav>

        <ul>

            <li><a href="index.php">Accueil</a></li>

            <?php while($cat = $categories->fetch(PDO::FETCH_ASSOC)){ ?>

                <li>

                    <a href="index.php?action=categorie&id=<?php echo $cat["id"]; ?>">

                        <?php echo $cat["libelle"]; ?>

                    </a>

                </li>

            <?php } ?>

        </ul>

    </nav>

</header>

<main>