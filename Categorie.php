<?php
class Categorie {
    private $conn;
    private $table = "categories";

    public $id;
    public $libelle;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $sql = "INSERT INTO " . $this->table . " (libelle) VALUES (?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$this->libelle]);
    }

    public function read() {
        return $this->conn->query("SELECT * FROM " . $this->table);
    }

    public function update() {
        $sql = "UPDATE " . $this->table . " SET libelle=? WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$this->libelle, $this->id]);
    }

    public function delete() {
        $sql = "DELETE FROM " . $this->table . " WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$this->id]);
    }
}
?>