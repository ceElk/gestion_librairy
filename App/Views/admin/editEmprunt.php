<h1>Modifier un emprunt</h1>

<p>
    <strong>Utilisateur :</strong>
    <?= htmlspecialchars($emprunt->prenom . ' ' . $emprunt->nom) ?>
</p>

<p>
    <strong>Livre :</strong>
    <?= htmlspecialchars($emprunt->titre) ?>
</p>

<p>
    <strong>Auteur :</strong>
    <?= htmlspecialchars($emprunt->auteur) ?>
</p>

<hr>

<form method="POST"
      action="<?= BASE_URL ?>/?controller=admin&action=editEmprunt&id=<?= $emprunt->id_emprunt ?>">

    <label>Date emprunt :</label>
    <input type="date" name="date_emprunt"
           value="<?= htmlspecialchars($emprunt->date_emprunt ?? '') ?>">

    <br><br>

    <label>Date retour prévue :</label>
    <input type="date" name="date_retour_prevue"
           value="<?= htmlspecialchars($emprunt->date_retour_prevue ?? '') ?>">

    <br><br>

    <label>Date retour effective :</label>
    <input type="date" name="date_retour_effective"
           value="<?= htmlspecialchars($emprunt->date_retour_effective ?? '') ?>">

    <br><br>

    <button type="submit">Modifier</button>

</form>

<br>

<a href="<?= BASE_URL ?>/?controller=admin&action=emprunts">
    ← Retour
</a>
