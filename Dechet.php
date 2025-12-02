<?php
require_once "C:/xampppp/htdocs/ecotrack/Database.php";

class DechetModel {

    private $idDechet;
    private $type;
    private $poids;
    private $recyclable;
    private $idUser;
    private $id; // Référence vers produit.id

    private $conn;

    // ---------------- CONSTRUCTEUR ----------------
    public function __construct($data = []) {
        $this->conn       = Database::getConnexion();
        $this->idDechet   = $data['idDechet'] ?? null;
        $this->type       = $data['type'] ?? '';
        $this->poids      = $data['poids'] ?? 0;
        $this->recyclable = $data['recyclable'] ?? 0;
        $this->idUser     = $data['idUser'] ?? null;
        $this->id         = $data['id'] ?? null; // id produit
    }

    // ---------------- GETTERS ----------------
    public function getIdDechet() { return $this->idDechet; }
    public function getType() { return $this->type; }
    public function getPoids() { return $this->poids; }
    public function getRecyclable() { return $this->recyclable; }
    public function getIdUser() { return $this->idUser; }
    public function getIdProduit() { return $this->id; }

    // ---------------- SETTERS ----------------
    public function setType($type) { $this->type = $type; }
    public function setPoids($poids) { $this->poids = $poids; }
    public function setRecyclable($recyclable) { $this->recyclable = $recyclable; }
    public function setIdUser($idUser) { $this->idUser = $idUser; }
    public function setIdProduit($id) { $this->id = $id; }
}
?>
