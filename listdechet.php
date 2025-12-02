<?php
// $dechets fourni par le controller
?>

<h2>Liste des Déchets</h2>

<a href="index.php?page=addechet" class="btn btn-primary">Ajouter un déchet</a>

<table border="1" width="100%" style="margin-top:20px;">
    <thead>
        <tr>
            <th>ID</th>
            <th>Type</th>
            <th>Poids (kg)</th>
            <th>Recyclable</th>
            <th>ID User</th>
            <th>Produit</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($dechets as $d): ?>
            <tr>
                <td><?= $d['idDechet'] ?></td>
                <td><?= htmlspecialchars($d['type']) ?></td>
                <td><?= $d['poids'] ?></td>
                <td><?= $d['recyclable'] ? "Oui" : "Non" ?></td>
                <td><?= $d['idUser'] ?></td>
                <td><?= $d['produit_nom'] ?? "Aucun" ?></td>

                <td>
                    <a href="index.php?page=editdechet&id=<?= $d['idDechet'] ?>">Modifier</a> |
                    <a href="index.php?page=suppdechet&id=<?= $d['idDechet'] ?>"
                       onclick="return confirm('Supprimer ce déchet ?');">
                       Supprimer
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
