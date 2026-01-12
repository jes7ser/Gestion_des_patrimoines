<?php
// app/Controllers/AuthController.php

class AuthController {
    private $agentModel;

    public function __construct() {
        $this->agentModel = new Agent();
    }

    public function login() {
        if (isLoggedIn()) {
            redirect(isAdmin() ? 'admin' : 'agent');
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = sanitize($_POST['email']);
            $password = $_POST['password'];

            if (empty($email) || empty($password)) {
                $error = "Veuillez remplir tous les champs.";
            } else {
                $user = $this->agentModel->findByEmail($email);
                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['nom'] = $user['nom'];
                    $_SESSION['prenom'] = $user['prenom'];
                    $_SESSION['role'] = $user['role'];
                    
                    redirect($user['role'] === 'ADMIN' ? 'admin' : 'agent');
                } else {
                    $error = "Email ou mot de passe incorrect.";
                }
            }
        }
        
        view('login', ['error' => $error]);
    }

    public function logout() {
        session_unset();
        session_destroy();
        redirect('login');
    }
}
?>
