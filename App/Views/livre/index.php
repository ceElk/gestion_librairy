

<div class="catalogue-header">
    <h1>Catalogue des livres</h1>
    <a href="<?= BASE_URL ?>/?controller=livre&action=create" class="btn-add-book">
        <span class="btn-icon">➕</span>
        Ajouter un livre
    </a>
</div>


<?php if (empty($livres)) : ?>

    <p>Aucun livre disponible pour le moment.</p>

<?php else : ?>

    <div class="catalogue">

        <?php foreach ($livres as $livre) : ?>

            <div class="livre-card">
                <h3><?= htmlspecialchars($livre->titre) ?></h3>

                <p><strong>Auteur :</strong> 
                    <?= htmlspecialchars($livre->auteur) ?>
                </p>
                <p>
    <strong>Statut :</strong>
    
    <?php if($livre->statut === 'disponible'): ?>
        <span style="color:green;">Disponible</span>
    <?php else: ?>
        <span style="color:red;">Emprunté</span>
    <?php endif; ?>
</p>

                <p><strong>Année :</strong> 
                    <?= htmlspecialchars($livre->annee_publication) ?>
                </p>
                <?php if(isset($_SESSION['user']) && $_SESSION['user']['role'] === 'user'): ?>

                    <?php if(isset($_SESSION['user']) && $_SESSION['user']['role'] === 'user'): ?>

<a href="<?= BASE_URL ?>/?controller=emprunt&action=create&id=<?= $livre->id_livre ?>"
   class="btn-borrow">
   📚 Emprunter
</a>

<?php endif; ?>


<?php endif; ?>

                <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') : ?>
                    <div class="admin-actions">
                        <a href="<?= BASE_URL ?>/?controller=livre&action=edit&id=<?= $livre->id_livre ?>">
                            Modifier
                        </a>

                        <a href="<?= BASE_URL ?>/?controller=livre&action=delete&id=<?= $livre->id_livre ?>"
                           onclick="return confirm('Supprimer ce livre ?')">
                            Supprimer
                        </a>
                    </div>
                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    </div>

<?php endif; ?>
