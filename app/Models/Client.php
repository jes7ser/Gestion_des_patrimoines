<?php
// app/Models/Client.php

class Client extends Model {

    public function getAll() {
        return $this->query("SELECT * FROM clients WHERE is_archived = 0 ORDER BY id DESC")->fetchAll();
    }

    public function search($term) {
        $term = "%$term%";
        return $this->query("SELECT * FROM clients WHERE (nom LIKE ? OR prenom LIKE ? OR cin LIKE ?) AND is_archived = 0 ORDER BY nom", [$term, $term, $term])->fetchAll();
    }

    public function archive($id) {
        return $this->query("UPDATE clients SET is_archived = 1 WHERE id = ?", [$id]);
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

    public function delete($id) {
        return $this->query("DELETE FROM clients WHERE id = ?", [$id]);
    }
}
?>
