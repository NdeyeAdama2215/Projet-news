<?php include "app/views/layouts/header.php"; ?>

<div class="article-complet">

    <span class="badge">

        <?php echo $article["libelle"]; ?>

    </span>

    <span class="date">

        <?php echo date("d/m/Y", strtotime($article["dateCreation"])); ?>

    </span>

    <h2>

        <?php echo $article["titre"]; ?>

    </h2>

    <p>

        <?php echo nl2br($article["contenu"]); ?>

    </p>

    <a class="retour"

    href="index.php">

        ← Retour

    </a>

</div>

<?php include "app/views/layouts/footer.php"; ?>