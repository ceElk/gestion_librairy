<h1>Gestion des utilisateurs</h1>

<a href="?controller=admin&action=addUser">➕ Ajouter utilisateur</a>

<table border="1" cellpadding="10">

<tr>
    <th>Nom</th>
    <th>Email</th>
    <th>Livre emprunté</th>
    <th>Date emprunt</th>
    <th>Retour</th>
    <th>Actions</th>
</tr>

<?php foreach ($users as $u): ?>

<tr>
    <td>
        <?= htmlspecialchars($u->prenom . ' ' . $u->nom) ?>
    </td>

    <td><?= htmlspecialchars($u->email) ?></td>

    <td>
        <?= $u->titre ? htmlspecialchars($u->titre) : '—' ?>
    </td>

    <td>
        <?= $u->date_emprunt ?? '—' ?>
    </td>

    <td>
        <?= $u->date_retour_effective ?? 'Non rendu' ?>
    </td>

    <td>
        <a href="?controller=admin&action=editUser&id=<?= $u->id_emprunteur ?>">
            Modifier
        </a>

        |

        <a href="?controller=admin&action=deleteUser&id=<?= $u->id_emprunteur ?>"
           onclick="return confirm('Supprimer cet utilisateur ?')">
            Supprimer
        </a>
    </td>

</tr>

<?php endforeach; ?>

</table>
