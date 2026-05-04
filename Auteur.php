<?php
class Auteur {
    private $conn;
    private $table = "auteurs";

    public $id;
    public $nom;
    public $prenom;
    public $nationalite;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $sql = "INSERT INTO " . $this->table . " (nom, prenom, nationalite) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$this->nom, $this->prenom, $this->nationalite]);
    }

    public function read() {
        $sql = "SELECT * FROM " . $this->table;
        return $this->conn->query($sql);
    }

    public function update() {
        $sql = "UPDATE " . $this->table . " SET nom=?, prenom=?, nationalite=? WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$this->nom, $this->prenom, $this->nationalite, $this->id]);
    }

    public function delete() {
        $sql = "DELETE FROM " . $this->table . " WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$this->id]);
    }
}
?>