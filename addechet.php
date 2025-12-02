<?php
require_once "C:/xampppp/htdocs/ecotrack/Database.php";

$message = '';
$message_type = '';
$conn = Database::getConnexion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $categorie = trim($_POST['categorie'] ?? '');
    $poids = $_POST['poids'] ?? '';

    $errors = [];

    if (empty($nom)) $errors[] = "Le nom du déchet est obligatoire";
    if (empty($categorie)) $errors[] = "La catégorie est obligatoire";
    if (empty($poids) || !is_numeric($poids) || $poids < 0) $errors[] = "Le poids doit être un nombre positif";

    if (empty($errors)) {
        try {
            // 1️⃣ Insérer dans produit
            $stmtProduit = $conn->prepare("INSERT INTO produit (nom, categorie, empreinteCarbone) VALUES (:nom, :categorie, 0)");
            $stmtProduit->execute([
                ':nom' => $nom,
                ':categorie' => $categorie
            ]);

            // Récupérer l'id généré
            $idProduit = $conn->lastInsertId();

            // 2️⃣ Insérer dans dechet
            $stmtDechet = $conn->prepare("INSERT INTO dechet (type, poids, recyclable, id) VALUES (:type, :poids, :recyclable, :id)");
            $stmtDechet->execute([
                ':type' => $categorie,
                ':poids' => floatval($poids),
                ':recyclable' => ($categorie === 'Recyclable' ? 1 : 0),
                ':id' => $idProduit
            ]);

            header("Location: listdechet.php?success=1");
            exit;

        } catch (PDOException $e) {
            $message = "Erreur SQL : " . $e->getMessage();
            $message_type = 'error';
        }
    } else {
        $message = implode('<br>', $errors);
        $message_type = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ajouter un Déchet - EcoTrack</title>
<style>
* {margin:0; padding:0; box-sizing:border-box;}
body {font-family:'Arial', sans-serif; background:linear-gradient(135deg,#667eea,#764ba2); min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px;}
.form-container {width:100%; max-width:500px; background:white; border-radius:15px; box-shadow:0 10px 30px rgba(0,0,0,0.3); overflow:hidden; animation:fadeIn 0.5s ease;}
.form-header {background:linear-gradient(135deg,#3498db,#2980b9); color:white; padding:30px 20px; text-align:center;}
.form-header h2 {font-size:28px; margin-bottom:10px;}
.form-header p {opacity:0.9; font-size:14px;}
.form-body {padding:30px;}
.form-group {margin-bottom:25px; position:relative;}
.form-group label {display:block; margin-bottom:8px; font-weight:600; color:#2c3e50; font-size:14px;}
.form-group input, .form-group select {width:100%; padding:12px 15px; border:2px solid #e9ecef; border-radius:8px; font-size:14px; transition:all 0.3s ease; background:#f8f9fa;}
.form-group input:focus, .form-group select:focus {outline:none; border-color:#3498db; background:white; box-shadow:0 0 0 3px rgba(52,152,219,0.1);}
.form-group input.error, .form-group select.error {border-color:#e74c3c; box-shadow:0 0 0 3px rgba(231,76,60,0.1);}
.btn {width:100%; padding:15px; background:linear-gradient(135deg,#3498db,#2980b9); color:white; border:none; border-radius:8px; font-size:16px; font-weight:600; cursor:pointer; transition:all 0.3s ease; text-transform:uppercase; letter-spacing:0.5px;}
.btn:hover {transform:translateY(-2px); box-shadow:0 5px 15px rgba(52,152,219,0.4);}
.btn:disabled {background:#bdc3c7; cursor:not-allowed; transform:none; box-shadow:none;}
.message {padding:12px; border-radius:8px; margin-bottom:20px; text-align:center; font-weight:500;}
.message.error {background:#ffe6e6; color:#d63031; border:1px solid #ff7675;}
.message.success {background:#e6f7e6; color:#27ae60; border:1px solid #2ecc71;}
.form-footer {text-align:center; margin-top:20px; padding-top:20px; border-top:1px solid #e9ecef;}
.form-footer a {color:#3498db; text-decoration:none; font-weight:500;}
.form-footer a:hover {text-decoration:underline;}
.required::after {content:" *"; color:#e74c3c;}
@keyframes fadeIn {from{opacity:0; transform:translateY(20px);} to{opacity:1; transform:translateY(0);}}
.error-text {color:#e74c3c; font-size:12px; margin-top:5px; display:block;}
</style>
</head>
<body>
<div class="form-container">
    <div class="form-header">
        <h2>♻️ Ajouter un Déchet</h2>
        <p>Enregistrez un nouveau déchet dans le système EcoTrack</p>
    </div>
    <div class="form-body">
        <?php if ($message): ?>
            <div class="message <?= $message_type ?>"><?= $message ?></div>
        <?php endif; ?>

        <form method="POST" id="dechetForm" novalidate>
            <div class="form-group">
                <label for="nom" class="required">Nom du déchet</label>
                <input type="text" name="nom" id="nom" required placeholder="Ex: Papier, Plastique, Verre..."
                       value="<?= isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : '' ?>">
            </div>

            <div class="form-group">
                <label for="categorie" class="required">Catégorie</label>
                <select name="categorie" id="categorie" required>
                    <option value="">Sélectionnez une catégorie</option>
                    <option value="Recyclable" <?= (isset($_POST['categorie']) && $_POST['categorie']=='Recyclable')?'selected':'' ?>>♻️ Recyclable</option>
                    <option value="Non Recyclable" <?= (isset($_POST['categorie']) && $_POST['categorie']=='Non Recyclable')?'selected':'' ?>>❌ Non Recyclable</option>
                    <option value="Compostable" <?= (isset($_POST['categorie']) && $_POST['categorie']=='Compostable')?'selected':'' ?>>🍃 Compostable</option>
                    <option value="Dangerous" <?= (isset($_POST['categorie']) && $_POST['categorie']=='Dangerous')?'selected':'' ?>>☣️ Dangereux</option>
                </select>
            </div>

            <div class="form-group">
                <label for="poids" class="required">Poids (kg)</label>
                <input type="number" name="poids" id="poids" step="0.01" min="0" required placeholder="Ex: 2.5"
                       value="<?= isset($_POST['poids']) ? htmlspecialchars($_POST['poids']) : '' ?>">
            </div>

            <button type="submit" class="btn" id="submitBtn">💾 Enregistrer le Déchet</button>
        </form>

        <div class="form-footer">
            <a href="listdechet.php">← Retour à la liste des déchets</a>
        </div>
    </div>
</div>

<script>
document.getElementById('dechetForm').addEventListener('submit', function(e){
    const nom = document.getElementById('nom').value;
    const categorie = document.getElementById('categorie').value;
    const poids = document.getElementById('poids').value;
    const submitBtn = document.getElementById('submitBtn');
    let errors = [];
    let isValid = true;

    if (!nom.trim()){ errors.push("Le nom du déchet est obligatoire"); isValid=false;}
    if (!categorie){ errors.push("Veuillez sélectionner une catégorie"); isValid=false;}
    if (!poids || isNaN(poids) || parseFloat(poids)<0){ errors.push("Le poids doit être un nombre positif"); isValid=false;}

    if(!isValid){
        e.preventDefault();
        const errorContainer = document.createElement('div');
        errorContainer.className = 'message error';
        errorContainer.innerHTML = '<strong>Veuillez corriger les erreurs :</strong><br>'+errors.join('<br>');
        const existingMessage = document.querySelector('.message');
        if(existingMessage) existingMessage.remove();
        document.querySelector('.form-body').insertBefore(errorContainer, document.getElementById('dechetForm'));
        window.scrollTo({ top:0, behavior:'smooth' });
    } else {
        submitBtn.disabled=true;
        submitBtn.innerHTML='⏳ Enregistrement en cours...';
    }
});
</script>
</body>
</html>
