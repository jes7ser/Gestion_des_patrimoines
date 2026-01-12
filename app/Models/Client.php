<?php
// app/Models/Client.php

class Client extends Model {

    public function getAll() {
        return $this->query("SELECT * FROM clients ORDER BY id DESC")->fetchAll();
    }

    public function search($term) {
        $term = "%$term%";
        return $this->query("SELECT * FROM clients WHERE nom LIKE ? OR prenom LIKE ? OR cin LIKE ? ORDER BY nom", [$term, $term, $term])->fetchAll();
    }

    public function findById($id) {
        return $this->query("SELECT * FROM clients WHERE id = ?", [$id])->fetch();
    }

    public function findByCin($cin) {
        return $this->query("SELECT * FROM clients WHERE cin = ?", [$cin])->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO clients (nom, prenom, cin, telephone, email, adresse) VALUES (?, ?, ?, ?, ?, ?)";
        $this->query($sql, array_values($data));
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $sql = "UPDATE clients SET nom=?, prenom=?, cin=?, telephone=?, email=?, adresse=? WHERE id=?";
        $params = array_values($data);
        $params[] = $id;
        return $this->query($sql, $params);
    }
}
?>
