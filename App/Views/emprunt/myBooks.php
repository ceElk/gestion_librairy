<div class="emprunts-header">
    <h1>Mes Emprunts</h1>
    <div class="emprunts-stats">
        <span class="stat-badge">
            <?= count($emprunts) ?> livre<?= count($emprunts) > 1 ? 's' : '' ?> en cours
        </span>
    </div>
</div>

<?php if(empty($emprunts)): ?>

    <div class="empty-state">
        <div class="empty-icon">📖</div>
        <h2>Aucun emprunt en cours</h2>
        <p>Explorez notre catalogue pour emprunter votre premier livre.</p>
        <a href="<?= BASE_URL ?>/?controller=livre&action=index" class="btn-explore">
            Découvrir le catalogue
        </a>
    </div>

<?php else: ?>

    <div class="emprunts-grid">
        <?php foreach($emprunts as $e): ?>
            <?php
                // Calculer les jours restants
                $dateRetour = new DateTime($e->date_retour_prevue);
                $aujourdhui = new DateTime();
                $joursRestants = $aujourdhui->diff($dateRetour)->days;
                $enRetard = $aujourdhui > $dateRetour;
                
                // Déterminer la classe de statut
                if($enRetard) {
                    $statusClass = 'status-late';
                    $statusText = 'En retard';
                    $statusIcon = '⚠️';
                } elseif($joursRestants <= 3) {
                    $statusClass = 'status-soon';
                    $statusText = 'À retourner bientôt';
                    $statusIcon = '⏰';
                } else {
                    $statusClass = 'status-ok';
                    $statusText = 'En cours';
                    $statusIcon = '📚';
                }
            ?>
            
            <article class="emprunt-card <?= $statusClass ?>">
                <div class="emprunt-header">
                    <div class="book-icon"><?= $statusIcon ?></div>
                    <span class="emprunt-status"><?= $statusText ?></span>
                </div>
                
                <div class="emprunt-content">
                    <h3 class="book-title"><?= htmlspecialchars($e->titre) ?></h3>
                    
                    <?php if(isset($e->auteur)): ?>
                    <p class="book-author"><?= htmlspecialchars($e->auteur) ?></p>
                    <?php endif; ?>
                    
                    <div class="emprunt-dates">
                        <div class="date-item">
                            <span class="date-label">Emprunté le</span>
                            <span class="date-value">
                                <?= date('d/m/Y', strtotime($e->date_emprunt)) ?>
                            </span>
                        </div>
                        
                        <div class="date-item">
                            <span class="date-label">Retour prévu</span>
                            <span class="date-value <?= $enRetard ? 'date-late' : '' ?>">
                                <?= date('d/m/Y', strtotime($e->date_retour_prevue)) ?>
                            </span>
                        </div>
                    </div>
                    
                    <?php if(!$enRetard && $joursRestants >= 0): ?>
                    <div class="days-remaining">
                        <span class="days-number"><?= $joursRestants ?></span>
                        <span class="days-text">jour<?= $joursRestants > 1 ? 's' : '' ?> restant<?= $joursRestants > 1 ? 's' : '' ?></span>
                    </div>
                    <?php elseif($enRetard): ?>
                    <div class="days-remaining days-late">
                        <span class="days-number"><?= $joursRestants ?></span>
                        <span class="days-text">jour<?= $joursRestants > 1 ? 's' : '' ?> de retard</span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="emprunt-actions">
                <a href="<?= BASE_URL ?>/?controller=emprunt&action=returnBook&id=<?= $e->id_emprunt ?>"
   onclick="return confirm('Confirmer le retour ?')">
   Rendre
</a>

                </div>
            </article>
            
        <?php endforeach; ?>
    </div>

<?php endif; ?>