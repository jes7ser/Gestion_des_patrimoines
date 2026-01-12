<?php
// app/Core/Connexion.php

class Connexion {
    private $connexion;

    public function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $username = DB_USER;
            $password = DB_PASS;
            
            $this->connexion = new PDO($dsn, $username, $password);
            $this->connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->connexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Problème au niveau de la connexion!!! <br> erreur: " . $e->getMessage();
            die();
        }
    }

    public function getConnexion() {
        return $this->connexion;
    }
}
?>
