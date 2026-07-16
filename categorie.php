<?php

include("includes/connexion.php");
include("includes/header.php");

$id = $_GET["id"];

$sql = "SELECT *
FROM Article
WHERE categorie=$id
ORDER BY dateCreation DESC";

$resultat = $connexion->query($sql);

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

...</p>

</div>

<?php

}

include("includes/footer.php");

?>