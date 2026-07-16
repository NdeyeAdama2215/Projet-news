<?php include "app/views/layouts/header.php"; ?>

<h2>Ajouter un article</h2>

<form method="POST">

    <label>Titre</label>

    <input
    type="text"
    name="titre"
    required>

    <label>Contenu</label>

    <textarea
    name="contenu"
    rows="10"
    required></textarea>

    <label>Catégorie</label>

    <select
    name="categorie">

        <?php while($cat = $categories->fetch(PDO::FETCH_ASSOC)){ ?>

            <option value="<?php echo $cat["id"]; ?>">

                <?php echo $cat["libelle"]; ?>

            </option>

        <?php } ?>

    </select>

    <input
    type="submit"
    name="ajouter"
    value="Ajouter l'article">

</form>

<?php include "app/views/layouts/footer.php"; ?>