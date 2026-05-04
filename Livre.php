<?php
class Livre {
    private $conn;
    private $table = "livres";

    public $id;
    public $titre;
    public $isbn;
    public $annee;
    public $quantite;
    public $auteur_id;
    public $categorie_id;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $sql = "INSERT INTO livres (titre, isbn, annee, quantite, auteur_id, categorie_id) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $this->titre,
            $this->isbn,
            $this->annee,
            $this->quantite,
            $this->auteur_id,
            $this->categorie_id
        ]);
    }

    public function read() {
        $sql = "SELECT l.*, a.nom, c.libelle 
                FROM livres l
                JOIN auteurs a ON l.auteur_id = a.id
                JOIN categories c ON l.categories_id = c.id";
        return $this->conn->query($sql);
    }

    public function update() {
        $sql = "UPDATE livres SET titre=?, isbn=?, annee=?, quantite=?, auteur_id=?, categorie_id=? WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $this->titre,
            $this->isbn,
            $this->annee,
            $this->quantite,
            $this->auteur_id,
            $this->categorie_id,
            $this->id
        ]);
    }

    public function delete() {
        $sql = "DELETE FROM livres WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$this->id]);
    }
}
?>
