<?php include "app/views/layouts/header.php"; ?>

<h2>Articles de cette catégorie</h2>

<?php while($row = $articles->fetch(PDO::FETCH_ASSOC)){ ?>

<div class="article">

    <span class="badge">

        <?php echo $row["libelle"]; ?>

    </span>

    <span class="date">

        <?php echo date("d/m/Y", strtotime($row["dateCreation"])); ?>

    </span>

    <h3>

        <?php echo $row["titre"]; ?>

    </h3>

    <p>

        <?php echo substr($row["contenu"],0,180); ?>...

    </p>

    <a class="lire"

    href="index.php?action=show&id=<?php echo $row["id"]; ?>">

        Lire la suite →

    </a>

</div>

<?php } ?>

<?php include "app/views/layouts/footer.php"; ?>