<?php
// $dechet = données du déchet
// $produits = liste des produits
?>

<h2>Modifier un Déchet</h2>

<form action="index.php?page=editdechet_action" method="POST">
    
    <input type="hidden" name="idDechet" value="<?= $dechet['idDechet'] ?>">

    <label>Type :</label>
    <input type="text" name="type" value="<?= htmlspecialchars($dechet['type']) ?>" required><br><br>

    <label>Poids (kg) :</label>
    <input type="number" step="0.01" name="poids" value="<?= $dechet['poids'] ?>" required><br><br>

    <label>Recyclable :</label>
    <select name="recyclable">
        <option value="1" <?= $dechet['recyclable'] == 1 ? 'selected' : '' ?>>Oui</option>
        <option value="0" <?= $dechet['recyclable'] == 0 ? 'selected' : '' ?>>Non</option>
    </select><br><br>

    <label>ID User :</label>
    <input type="number" name="idUser" value="<?= $dechet['idUser'] ?>" required><br><br>

    <label>Produit associé :</label>
    <select name="id">
        <?php foreach ($produits as $p): ?>
            <option value="<?= $p['id'] ?>" 
                <?= $p['id'] == $dechet['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['nom']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Modifier</button>
</form>

<br>
<a href="index.php?page=listdechet">Retour</a>
