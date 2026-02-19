

<div class="admin-hero">
    <div class="admin-hero-content">
        <h1>Tableau de bord</h1>
        <p class="hero-subtitle">Administration - Bibliothèque Aurore</p>
    </div>
</div>

<section class="admin-section">
    <div class="admin-container">
        
        <!-- Statistiques rapides -->
        <div class="admin-stats">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-content">
                    <span class="stat-number">
                        <?= $stats['total_users'] ?? '0' ?>
                    </span>
                    <span class="stat-label">Utilisateurs</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📚</div>
                <div class="stat-content">
                    <span class="stat-number">
                        <?= $stats['total_emprunts'] ?? '0' ?>
                    </span>
                    <span class="stat-label">Emprunts actifs</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📖</div>
                <div class="stat-content">
                    <span class="stat-number">
                        <?= $stats['total_livres'] ?? '0' ?>
                    </span>
                    <span class="stat-label">Livres au catalogue</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">✉️</div>
                <div class="stat-content">
                    <span class="stat-number">
                        <?= $stats['messages_non_lus'] ?? '0' ?>
                    </span>
                    <span class="stat-label">Messages non lus</span>
                </div>
            </div>
        </div>

        <!-- Cartes de gestion -->
        <h2 class="section-title">Gestion</h2>
        
        <div class="admin-dashboard">

            <div class="admin-card">
                <div class="card-header">
                    <div class="card-icon">👤</div>
                    <h3>Gestion des utilisateurs</h3>
                </div>
                <p class="card-description">
                    Gérez les comptes utilisateurs, les rôles et les permissions.
                </p>
                <a href="<?= BASE_URL ?>/?controller=admin&action=users" class="card-btn">
                    <span>Voir les utilisateurs</span>
                    <span class="arrow">→</span>
                </a>
            </div>

            <div class="admin-card">
                <div class="card-header">
                    <div class="card-icon">📚</div>
                    <h3>Gestion des emprunts</h3>
                </div>
                <p class="card-description">
                    Suivez les emprunts en cours, les retards et l'historique.
                </p>
                <a href="<?= BASE_URL ?>/?controller=admin&action=emprunts" class="card-btn">
                    <span>Voir les emprunts</span>
                    <span class="arrow">→</span>
                </a>
            </div>

            <div class="admin-card">
                <div class="card-icon">📖</div>
                <div class="card-header">
                    <h3>Catalogue des livres</h3>
                </div>
                <p class="card-description">
                    Ajoutez, modifiez ou supprimez des livres du catalogue.
                </p>
                <a href="<?= BASE_URL ?>/?controller=livre&action=index" class="card-btn">
                    <span>Gérer le catalogue</span>
                    <span class="arrow">→</span>
                </a>
            </div>

            <div class="admin-card">
                <div class="card-header">
                    <div class="card-icon">✉️</div>
                    <h3>Messages contact</h3>
                </div>
                <p class="card-description">
                    Consultez et répondez aux messages des utilisateurs.
                </p>
                <a href="<?= BASE_URL ?>/?controller=admin&action=messages" class="card-btn">
                    <span>Voir les messages</span>
                    <span class="arrow">→</span>
                </a>
            </div>

        </div>

        <!-- Actions rapides -->
        <div class="quick-actions">
            <h2 class="section-title">Actions rapides</h2>
            <div class="actions-grid">
                <a href="<?= BASE_URL ?>/?controller=livre&action=create" class="action-btn">
                    <span class="action-icon">➕</span>
                    Ajouter un livre
                </a>
                <a href="<?= BASE_URL ?>/?controller=admin&action=reports" class="action-btn">
                    <span class="action-icon">📊</span>
                    Voir les rapports
                </a>
                <a href="<?= BASE_URL ?>/?controller=admin&action=settings" class="action-btn">
                    <span class="action-icon">⚙️</span>
                    Paramètres
                </a>
            </div>
        </div>

    </div>
</section>