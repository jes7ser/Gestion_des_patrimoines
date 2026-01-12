<?php
// app/Core/Model.php

class Model {
    protected $db; // PDO Instance

    public function __construct() {
        $con = new Connexion();
        $this->db = $con->getConnexion();
    }

    public function query($sql, $params = []) {
        if (empty($params)) {
             return $this->db->query($sql);
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}
?>
