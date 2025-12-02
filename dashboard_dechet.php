<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Déchets - EcoTrack</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header class="header">
        <nav class="nav">
            <div class="nav-brand">EcoTrack - BackOffice</div>
            <ul class="nav-links">
                <li><a href="index.php?action=dashboard-produits">Produits</a></li>
                <li><a href="index.php?action=dashboard-dechets">Déchets</a></li>
                <li><a href="index.php?action=list-dechets">Front Office</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h1>Dashboard Gestion des Déchets</h1>
        
        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Déchets</div>
                <div class="stat-value"><?= $stats['total_dechets'] ?? 0 ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Poids Total</div>
                <div class="stat-value"><?= number_format($stats['total_poids'] ?? 0, 2) ?> kg</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Déchets Recyclables</div>
                <div class="stat-value"><?= $stats['recyclables'] ?? 0 ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Déchets Non Recyclables</div>
                <div class="stat-value"><?= $stats['non_recyclables'] ?? 0 ?></div>
            </div>
        </div>

        <!-- Tableau des déchets -->
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2>Liste des Déchets</h2>
                <a href="index.php?action=add-dechet" class="btn btn-success">Ajouter un Déchet</a>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Poids (kg)</th>
                        <th>Recyclable</th>
                        <th>ID Utilisateur</th>
                        <th>Produit Associé</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($dechets)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">Aucun déchet trouvé</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($dechets as $dechet): ?>
                        <tr>
                            <td><?= htmlspecialchars($dechet['idDechet']) ?></td>
                            <td><?= htmlspecialchars($dechet['type']) ?></td>
                            <td><?= number_format($dechet['poids'], 2) ?></td>
                            <td>
                                <span style="color: <?= $dechet['recyclable'] ? '#2ecc71' : '#e74c3c' ?>;">
                                    <?= $dechet['recyclable'] ? 'Oui' : 'Non' ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($dechet['idUser']) ?></td>
                            <td><?= htmlspecialchars($dechet['produit_nom'] ?? 'Non associé') ?></td>
                            <td>
                                <a href="index.php?action=edit-dechet&id=<?= $dechet['idDechet'] ?>" class="btn btn-warning">Modifier</a>
                                <a href="index.php?action=delete-dechet&id=<?= $dechet['idDechet'] ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce déchet ?')">
                                    Supprimer
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Analyse du taux de recyclage -->
        <div class="card">
            <h2>Taux de Recyclage</h2>
            <?php
            $tauxRecyclage = $stats['total_dechets'] > 0 ? 
                ($stats['recyclables'] / $stats['total_dechets']) * 100 : 0;
            ?>
            <div style="background: #ecf0f1; border-radius: 5px; height: 30px; margin: 10px 0;">
                <div style="background: #2ecc71; height: 100%; width: <?= $tauxRecyclage ?>%; border-radius: 5px; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                    <?= number_format($tauxRecyclage, 1) ?>%
                </div>
            </div>
            <p>Pourcentage de déchets recyclables</p>
        </div>
    </div>

    <script src="../assets/cntrlsaisie.js"></script>
</body>
</html>