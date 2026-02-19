<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Plateforme Formations' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/base.css">
</head>

<body>

<header>

<?php if(isset($_SESSION['user'])): ?>

<p style="color:green;">
    Connecté :
    <?= htmlspecialchars($_SESSION['user']['prenom'] ?? '') ?>
    <?= htmlspecialchars($_SESSION['user']['nom'] ?? '') ?>
    (<?= htmlspecialchars($_SESSION['user']['role']) ?>)
</p>

<div class="welcome-hero">
    Bienvenue
    <?= htmlspecialchars($_SESSION['user']['prenom'] ?? '') ?>
    <?= htmlspecialchars($_SESSION['user']['nom'] ?? '') ?> 👋
</div>

<?php else: ?>

<p style="color:red;">Non connecté</p>

<?php endif; ?>

<div class="nav-container">
    <div class="logo">BIBLIOTHÈQUE AURORE</div>

    <ul class="nav-links">

        <li><a href="<?= BASE_URL ?>/?controller=home&action=index">Accueil</a></li>
        <li><a href="<?= BASE_URL ?>/?controller=livre&action=index">Catalogue</a></li>
        <li><a href="<?= BASE_URL ?>/?controller=home&action=about">À propos</a></li>
        <li><a href="<?= BASE_URL ?>/?controller=contact&action=index">Contact</a></li>

        <?php if(isset($_SESSION['user'])): ?>

            <li><a href="<?= BASE_URL ?>/?controller=emprunt&action=myBooks">Mes emprunts</a></li>

            <?php if($_SESSION['user']['role'] === 'admin'): ?>
                <li>
                    <a href="?controller=admin&action=index">
                        Dashboard Admin
                    </a>
                </li>
            <?php endif; ?>

            <li>
                <a href="<?= BASE_URL ?>/?controller=auth&action=logout">
                    Déconnexion
                </a>
            </li>

        <?php else: ?>

            <li><a href="<?= BASE_URL ?>/?controller=auth&action=login">Connexion</a></li>
            <li><a href="<?= BASE_URL ?>/?controller=auth&action=register">Inscription</a></li>

        <?php endif; ?>

    </ul>
</div>

</header>


<main>
    <?= $content ?>
</main>

<footer>
    <p>© <?= date('Y') ?> - Plateforme Formations</p>
</footer>

</body>
</html>
