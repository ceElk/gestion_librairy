<h1>Modifier utilisateur</h1>

<form method="POST">

    <label>Nom :</label><br>
    <input type="text" name="nom"
           value="<?= htmlspecialchars($user->nom ?? '') ?>"
           required><br><br>

    <label>Prénom :</label><br>
    <input type="text" name="prenom"
           value="<?= htmlspecialchars($user->prenom ?? '') ?>"
           required><br><br>

    <label>Email :</label><br>
    <input type="email" name="email"
           value="<?= htmlspecialchars($user->email ?? '') ?>"
           required><br><br>

    <label>Rôle :</label><br>
    <select name="role">
        <option value="user"
            <?= ($user->role ?? '') === 'user' ? 'selected' : '' ?>>
            Utilisateur
        </option>

        <option value="admin"
            <?= ($user->role ?? '') === 'admin' ? 'selected' : '' ?>>
            Admin
        </option>
    </select>

    <br><br>

    <button type="submit">Modifier</button>

</form>

<br>

<a href="?controller=admin&action=users">
    ← Retour
</a>
