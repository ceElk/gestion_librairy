<h1>Gestion des emprunts</h1>

<table border="1" cellpadding="10">

<tr>
    <th>Utilisateur</th>
    <th>Livre</th>
    <th>Date emprunt</th>
    <th>Retour prévu</th>
    <th>Statut</th>
    <th>Actions</th>
</tr>

<?php foreach ($emprunts as $e): ?>

<tr>
    <td>
        <?= htmlspecialchars($e->prenom . ' ' . $e->nom) ?>
    </td>

    <td><?= htmlspecialchars($e->titre) ?></td>

    <td><?= htmlspecialchars($e->date_emprunt) ?></td>

    <td><?= htmlspecialchars($e->date_retour_prevue) ?></td>

    <td>
        <?php if ($e->date_retour_effective): ?>
            <span style="color:green;">✅ Rendu</span>
        <?php else: ?>
            <span style="color:red;">❌ En cours</span>
        <?php endif; ?>
    </td>

    <td>

        <!-- Modifier -->
        <a href="<?= BASE_URL ?>/?controller=admin&action=editEmprunt&id=<?= $e->id_emprunt ?>">
            ✏️ Modifier
        </a>

        |

        <!-- Supprimer -->
        <a href="<?= BASE_URL ?>/?controller=admin&action=deleteEmprunt&id=<?= $e->id_emprunt ?>"
           onclick="return confirm('Supprimer cet emprunt ?')">
            🗑 Supprimer
        </a>

        <?php if (!$e->date_retour_effective): ?>
            |
            <!-- Forcer retour -->
            <a href="<?= BASE_URL ?>/?controller=admin&action=returnBook&id=<?= $e->id_emprunt ?>">
                📚 Forcer retour
            </a>
        <?php endif; ?>

    </td>

</tr>

<?php endforeach; ?>

</table>
