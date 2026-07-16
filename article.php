<?php

include("includes/connexion.php");
include("includes/header.php");

$id = $_GET["id"];

$sql = "SELECT * FROM Article
WHERE id=$id";

$resultat = $connexion->query($sql);

$article = $resultat->fetch_assoc();

?>

<h2>

<?php

echo $article["titre"];

?>

</h2>

<p>

<?php

echo $article["contenu"];

?>

</p>

<?php

include("includes/footer.php");

?>