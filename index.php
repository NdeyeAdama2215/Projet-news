<?php
include("includes/connexion.php");
include("includes/header.php");
$sql = "SELECT * FROM Article
ORDER BY dateCreation DESC";

$resultat = $connexion->query($sql);
?>

<h2>Les dernières actualités</h2>

<?php

while($article = $resultat->fetch_assoc()){

?>

<div class="article">

<h3>

<a href="article.php?id=<?php echo $article['id']; ?>">

<?php echo $article['titre']; ?>

</a>

</h3>

<p>

<?php

echo substr($article['contenu'],0,200);

?>

...

</p>
<a class="lire" href="article.php?id=<?php echo $article['id']; ?>">
    Lire la suite
</a>
</div>

<?php

}

include("includes/footer.php");

?>