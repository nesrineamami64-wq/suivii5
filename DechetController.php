<?php
require_once "C:/xampppp/htdocs/ecotrack/Database.php";

class DechetController {

    // Ajouter un déchet
    public static function addDechet($conn, $data) {
        try {
            // Préparer les données en sécurité
            $nom = $data['nom'] ?? null;
            $categorie = $data['categorie'] ?? null;
            $poids = isset($data['poids']) ? floatval($data['poids']) : null;

            // Vérification simple côté serveur
            if (!$nom || !$categorie || $poids === null) {
                return ['ok' => false, 'msg' => 'Données manquantes pour ajouter le déchet.'];
            }

            // Requête SQL sécurisée avec placeholders
            $sql = "INSERT INTO dechet (nom, type, poids) VALUES (:nom, :type, :poids)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
            $stmt->bindParam(':type', $categorie, PDO::PARAM_STR);
            $stmt->bindParam(':poids', $poids, PDO::PARAM_STR); // float peut être string

            $stmt->execute();

            return ['ok' => true, 'msg' => 'Déchet ajouté avec succès.'];
        } catch (PDOException $e) {
            // Retourne l'erreur pour debug, à supprimer en prod
            return ['ok' => false, 'msg' => "Erreur SQL : " . $e->getMessage()];
        }
    }

    // Optionnel : récupérer tous les déchets
    public static function getAllDechets($conn) {
        $stmt = $conn->query("SELECT * FROM dechet ORDER BY idDechet DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
