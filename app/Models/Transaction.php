<?php
// app/Models/Transaction.php

class Transaction extends Model {

    // Sales related methods
    public function createSale($data) {
        $sql = "INSERT INTO ventes (patrimoine_id, client_id, agent_id, prix_vente, mode_paiement, reference_bon, remarques) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $this->query($sql, array_values($data));
        return $this->db->lastInsertId();
    }

    public function getSale($id) {
        $sql = "SELECT v.*, p.code_patrimoine, p.nom as p_nom, p.adresse as p_adresse, p.type as p_type,
                       c.nom as c_nom, c.prenom as c_prenom, c.cin as c_cin, c.adresse as c_adresse,
                       a.nom as a_nom, a.prenom as a_prenom
                FROM ventes v
                JOIN patrimoines p ON v.patrimoine_id = p.id
                JOIN clients c ON v.client_id = c.id
                JOIN agents a ON v.agent_id = a.id
                WHERE v.id = ?";
        return $this->query($sql, [$id])->fetch();
    }

    public function countSales() {
        return $this->query("SELECT COUNT(*) FROM ventes")->fetchColumn();
    }

    public function getSaleByAssetId($pid) {
        return $this->query("SELECT * FROM ventes WHERE patrimoine_id = ? ORDER BY id DESC LIMIT 1", [$pid])->fetch();
    }

    // Rentals related methods
    public function createRental($data) {
        $sql = "INSERT INTO locations (patrimoine_id, client_id, agent_id, date_debut, date_fin, duree, type_duree, loyer_total, statut, reference_bon) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $this->query($sql, array_values($data));
        return $this->db->lastInsertId();
    }
    
    public function getRental($id) {
        $sql = "SELECT l.*, p.nom as p_nom, p.adresse as p_adresse, 
                c.nom as c_nom, c.prenom as c_prenom, c.cin as c_cin, c.adresse as c_adresse
                FROM locations l
                JOIN patrimoines p ON l.patrimoine_id = p.id
                JOIN clients c ON l.client_id = c.id
                WHERE l.id = ?";
        return $this->query($sql, [$id])->fetch();
    }

    public function countActiveRentals() {
        return $this->query("SELECT COUNT(*) FROM locations WHERE statut = 'EN_COURS'")->fetchColumn();
    }

    public function getRentalByAssetId($pid) {
        return $this->query("SELECT * FROM locations WHERE patrimoine_id = ? ORDER BY id DESC LIMIT 1", [$pid])->fetch();
    }

    // Payments
    public function createPayment($data) {
        $sql = "INSERT INTO paiements (location_id, periode, date_echeance, montant, statut) VALUES (?, ?, ?, ?, ?)";
        return $this->query($sql, array_values($data));
    }

    public function getPayments($filter = 'ALL') {
        $sql = "SELECT p.*, l.reference_bon, c.nom, c.prenom 
                FROM paiements p 
                JOIN locations l ON p.location_id = l.id 
                JOIN clients c ON l.client_id = c.id ";
        
        $params = [];
        if ($filter != 'ALL') {
            $sql .= "WHERE p.statut = ? ";
            $params[] = $filter;
        }
        $sql .= "ORDER BY p.date_echeance ASC";
        return $this->query($sql, $params)->fetchAll();
    }

    public function getRentalPayments($rental_id) {
        return $this->query("SELECT * FROM paiements WHERE location_id = ? ORDER BY date_echeance", [$rental_id])->fetchAll();
    }

    public function pay($id, $mode) {
        return $this->query("UPDATE paiements SET statut = 'PAYE', date_paiement = NOW(), mode_paiement = ? WHERE id = ?", [$mode, $id]);
    }


}
?>
