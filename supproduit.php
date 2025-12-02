<?php
require_once "C:/xampppp/htdocs/ecotrack/Database.php";
require_once "C:/xampppp/htdocs/ecotrack/Controller/ProduitController.php";

$conn = Database::getConnexion();

// Vérifier si un id est passé
if (!isset($_GET['id'])) {
    header("Location: listproduit.php");
    exit;
}

$id = (int) $_GET['id'];

// Charger le produit existant pour vérifier son existence
try {
    $produit = ProduitController::getProduitById($conn, $id);
} catch (PDOException $e) {
    header("Location: listproduit.php?error=" . urlencode("Erreur: " . $e->getMessage()));
    exit;
}

// Vérifier si le produit existe
if (!$produit || !isset($produit['id'])) {
    header("Location: listproduit.php?error=Produit introuvable");
    exit;
}

// Traitement de la suppression
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {
        $result = ProduitController::removeProduit($conn, $id);
        
        // Vérifier que $result est un tableau avant d'y accéder
        if (is_array($result) && isset($result['ok'])) {
            if ($result['ok']) {
                header("Location: listproduit.php?deleted=1");
                exit;
            } else {
                header("Location: listproduit.php?error=" . urlencode($result['msg']));
                exit;
            }
        } else {
            // Si $result n'est pas un tableau (retourne un booléen par exemple)
            if ($result) {
                header("Location: listproduit.php?deleted=1");
                exit;
            } else {
                header("Location: listproduit.php?error=Erreur lors de la suppression");
                exit;
            }
        }
    } else {
        // Annulation de la suppression
        header("Location: listproduit.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer un Produit - EcoTrack</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .confirmation-container {
            width: 100%;
            max-width: 500px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            animation: fadeIn 0.5s ease;
        }

        .confirmation-header {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }

        .confirmation-header h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .confirmation-body {
            padding: 30px;
            text-align: center;
        }

        .warning-icon {
            font-size: 4rem;
            color: #e74c3c;
            margin-bottom: 20px;
        }

        .product-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            text-align: left;
        }

        .product-info h3 {
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .product-detail {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            padding: 5px 0;
            border-bottom: 1px solid #e9ecef;
        }

        .product-detail:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: #7f8c8d;
        }

        .detail-value {
            color: #2c3e50;
        }

        .confirmation-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 25px;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-danger {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #95a5a6, #7f8c8d);
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-danger:hover {
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
        }

        .btn-secondary:hover {
            box-shadow: 0 5px 15px rgba(149, 165, 166, 0.4);
        }

        .warning-message {
            background: #fff9e6;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            color: #856404;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        form {
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="confirmation-container">
        <div class="confirmation-header">
            <h2>🗑️ Supprimer un Produit</h2>
            <p>Confirmez la suppression de ce produit</p>
        </div>

        <div class="confirmation-body">
            <div class="warning-icon">⚠️</div>
            
            <div class="warning-message">
                <strong>Attention :</strong> Cette action est irréversible. Une fois supprimé, le produit ne pourra pas être récupéré.
            </div>

            <div class="product-info">
                <h3>Produit à supprimer</h3>
                <div class="product-detail">
                    <span class="detail-label">ID :</span>
                    <span class="detail-value">#<?= htmlspecialchars($produit['id']) ?></span>
                </div>
                <div class="product-detail">
                    <span class="detail-label">Nom :</span>
                    <span class="detail-value"><?= htmlspecialchars($produit['nom']) ?></span>
                </div>
                <div class="product-detail">
                    <span class="detail-label">Catégorie :</span>
                    <span class="detail-value"><?= htmlspecialchars($produit['categorie']) ?></span>
                </div>
                <div class="product-detail">
                    <span class="detail-label">Empreinte Carbone :</span>
                    <span class="detail-value"><?= number_format($produit['empreinteCarbone'], 2) ?> kg CO₂</span>
                </div>
            </div>

            <form method="POST">
                <div class="confirmation-actions">
                    <button type="submit" name="confirm" value="yes" class="btn btn-danger">
                        🗑️ Confirmer la suppression
                    </button>
                    <a href="listproduit.php" class="btn btn-secondary">
                        ↩️ Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>