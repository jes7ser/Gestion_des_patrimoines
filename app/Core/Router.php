<?php
// app/Core/Router.php

class Router {
    public function dispatch($page, $action) {
        $controller = null;
        
        switch ($page) {
            case 'login':
                $controller = new AuthController();
                $controller->login();
                break;
            case 'logout':
                $controller = new AuthController();
                $controller->logout();
                break;
            case 'admin':
                requireAdmin();
                $controller = new AdminController();
                if ($action == 'agents') $controller->agents();
                elseif ($action == 'add_agent') $controller->addAgent();
                elseif ($action == 'edit_agent') $controller->editAgent();
                elseif ($action == 'delete_agent') $controller->deleteAgent();
                else $controller->dashboard();
                break;
            case 'agent':
                requireLogin();
                $controller = new AgentController();
                $controller->dashboard();
                break;
            case 'patrimoines':
                requireLogin();
                $controller = new PatrimoineController();
                if ($action == 'add') $controller->add();
                elseif ($action == 'edit') $controller->edit();
                elseif ($action == 'view') $controller->view();
                elseif ($action == 'delete') $controller->delete();
                else $controller->index();
                break;
            case 'clients':
                requireLogin();
                $controller = new CommercialController();
                if ($action == 'add') $controller->addClient();
                elseif ($action == 'edit') $controller->editClient();
                elseif ($action == 'delete') $controller->deleteClient();
                else $controller->clients();
                break;
            case 'ventes':
                requireLogin();
                $controller = new CommercialController();
                if ($action == 'add') $controller->addVente();
                elseif ($action == 'bon') $controller->bonVente();
                break;
            case 'locations':
                requireLogin();
                $controller = new CommercialController();
                if ($action == 'add') $controller->addLocation();
                elseif ($action == 'bon') $controller->bonLocation();
                break;
            case 'paiements':
                requireLogin();
                $controller = new PaymentController();
                if ($action == 'pay') $controller->process();
                else $controller->index();
                break;
            case 'historique':
                requireAdmin();
                $controller = new AdminController();
                $controller->history();
                break;
            default:
                // 404
                echo "Page introuvable";
                break;
        }
    }
}
?>
