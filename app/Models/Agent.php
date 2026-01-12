<?php
// app/Models/Agent.php

class Agent extends Model {

    public function findByEmail($email) {
        return $this->query("SELECT * FROM agents WHERE email = ?", [$email])->fetch();
    }

    public function findById($id) {
        return $this->query("SELECT * FROM agents WHERE id = ?", [$id])->fetch();
    }

    public function getAll() {
        return $this->query("SELECT * FROM agents ORDER BY date_creation DESC")->fetchAll();
    }

    public function create($nom, $prenom, $email, $password, $telephone, $role) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO agents (nom, prenom, email, password, telephone, role) VALUES (?, ?, ?, ?, ?, ?)";
        return $this->query($sql, [$nom, $prenom, $email, $hash, $telephone, $role]);
    }

    public function update($id, $nom, $prenom, $email, $telephone, $role, $password = null) {
        if ($password) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE agents SET nom=?, prenom=?, email=?, password=?, telephone=?, role=? WHERE id=?";
            return $this->query($sql, [$nom, $prenom, $email, $hash, $telephone, $role, $id]);
        } else {
            $sql = "UPDATE agents SET nom=?, prenom=?, email=?, telephone=?, role=? WHERE id=?";
            return $this->query($sql, [$nom, $prenom, $email, $telephone, $role, $id]);
        }
    }

    public function delete($id) {
        return $this->query("DELETE FROM agents WHERE id = ?", [$id]);
    }

    public function count() {
        return $this->query("SELECT COUNT(*) FROM agents")->fetchColumn();
    }
}
?>
