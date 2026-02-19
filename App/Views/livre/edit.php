<h1>Modifier un livre</h1>

<form method="post">

    <input type="text" name="titre"
           value="<?= htmlspecialchars($livre->titre) ?>" required>

    <input type="text" name="auteur"
           value="<?= htmlspecialchars($livre->auteur) ?>" required>

    <input type="text" name="isbn"
           value="<?= htmlspecialchars($livre->isbn) ?>" required>

    <input type="number" name="annee"
           value="<?= htmlspecialchars($livre->annee_publication) ?>" required>

    <button>Modifier</button>

</form>
