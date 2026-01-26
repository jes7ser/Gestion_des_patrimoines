<?php
// app/Models/Patrimoine.php

class Patrimoine extends Model {

    public function getAll() {
        return $this->query("SELECT * FROM patrimoines ORDER BY id DESC")->fetchAll();
    }

    public function findById($id) {
        return $this->query("SELECT * FROM patrimoines WHERE id = ?", [$id])->fetch();
    }

    public function findDetails($id) {
        $sql = "SELECT p.*, a.nom as agent_nom, a.prenom as agent_prenom FROM patrimoines p LEFT JOIN agents a ON p.agent_responsable_id = a.id WHERE p.id = ?";
        return $this->query($sql, [$id])->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO patrimoines (code_patrimoine, nom, type, adresse, quartier, surface, prix_base, description, date_acquisition, valeur_estimee, agent_responsable_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $this->query($sql, array_values($data));
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $sql = "UPDATE patrimoines SET nom=?, type=?, adresse=?, quartier=?, surface=?, prix_base=?, description=?, date_acquisition=?, valeur_estimee=?, etat=? WHERE id=?";
        $params = array_values($data);
        $params[] = $id;
        return $this->query($sql, $params);
    }

    public function delete($id) {
        return $this->query("DELETE FROM patrimoines WHERE id = ?", [$id]);
    }

    public function updateStatus($id, $status) {
        return $this->query("UPDATE patrimoines SET etat = ? WHERE id = ?", [$status, $id]);
    }

    public function stats() {
        return [
            'total' => $this->query("SELECT COUNT(*) FROM patrimoines")->fetchColumn(),
            'disponible' => $this->query("SELECT COUNT(*) FROM patrimoines WHERE etat = 'DISPONIBLE'")->fetchColumn(),
            'loue' => $this->query("SELECT COUNT(*) FROM patrimoines WHERE etat = 'LOUE'")->fetchColumn(),
            'vendu' => $this->query("SELECT COUNT(*) FROM patrimoines WHERE etat = 'VENDU'")->fetchColumn()
        ];
    }
    
    // History
    public function addHistory($patrimoine_id, $action, $agent_id, $commentaire) {
        $sql = "INSERT INTO historique_patrimoine (patrimoine_id, action, agent_id, commentaire) VALUES (?, ?, ?, ?)";
        return $this->query($sql, [$patrimoine_id, $action, $agent_id, $commentaire]);
    }

    public function getHistory($patrimoine_id) {
        $sql = "SELECT h.*, a.nom as agent_nom, a.prenom as agent_prenom FROM historique_patrimoine h LEFT JOIN agents a ON h.agent_id = a.id WHERE h.patrimoine_id = ? ORDER BY h.date_action DESC";
        return $this->query($sql, [$patrimoine_id])->fetchAll();
    }

    public function getGlobalHistory() {
        $sql = "SELECT h.*, p.nom as p_nom, p.code_patrimoine, a.nom as a_nom, a.prenom as a_prenom
                FROM historique_patrimoine h
                LEFT JOIN patrimoines p ON h.patrimoine_id = p.id
                LEFT JOIN agents a ON h.agent_id = a.id
                ORDER BY h.date_action DESC LIMIT 100";
        return $this->query($sql)->fetchAll();
    }

    public function getMonthlyActivity() {
        $sql = "SELECT 
                    DATE_FORMAT(date_action, '%Y-%m') as mois,
                    action,
                    COUNT(*) as count
                FROM historique_patrimoine
                WHERE action IN ('VENTE', 'LOCATION')
                AND date_action >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                GROUP BY mois, action
                ORDER BY mois ASC";
        return $this->query($sql)->fetchAll();
    }
}
?>
