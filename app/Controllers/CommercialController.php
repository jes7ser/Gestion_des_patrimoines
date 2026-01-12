<?php
// app/Controllers/CommercialController.php

class CommercialController {
    private $clientModel;
    private $transactionModel;
    private $patrimoineModel;

    public function __construct() {
        $this->clientModel = new Client();
        $this->transactionModel = new Transaction();
        $this->patrimoineModel = new Patrimoine();
    }

    // --- Clients ---
    public function clients() {
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        if ($search) {
            $clients = $this->clientModel->search($search);
        } else {
            $clients = $this->clientModel->getAll();
        }
        view('agent/clients', ['clients' => $clients, 'search' => $search]);
    }

    public function addClient() {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($this->clientModel->findByCin($_POST['cin'])) {
                $error = "CIN existant.";
            } else {
                $this->clientModel->create($_POST);
                setFlash('success', "Client ajouté.");
                redirect('clients');
            }
        }
        view('agent/client_form', ['error' => $error]);
    }

    public function editClient() {
        $id = (int)$_GET['id'];
        $client = $this->clientModel->findById($id);
        
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->clientModel->update($id, $_POST);
            setFlash('success', "Client modifié.");
            redirect('clients');
        }
        view('agent/client_form', ['client' => $client, 'error' => $error]);
    }

    // --- Sales ---
    public function addVente() {
        $pid = (int)$_GET['id'];
        $p = $this->patrimoineModel->findById($pid);

        if (!$p || $p['etat'] != 'DISPONIBLE') {
            setFlash('error', "Bien non disponible.");
            redirect('patrimoines');
        }

        $clients = $this->clientModel->getAll();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Prepare Transaction Data in Correct Order for SQL
                // SQL: patrimoine_id, client_id, agent_id, prix_vente, mode_paiement, reference_bon, remarques
                $data = [
                    $pid,
                    $_POST['client_id'],
                    $_SESSION['user_id'],
                    $_POST['prix_vente'],
                    $_POST['mode_paiement'],
                    'V-' . date('Ymd') . '-' . rand(1000, 9999),
                    isset($_POST['remarques']) ? $_POST['remarques'] : ''
                ];

                $vid = $this->transactionModel->createSale($data);
                $this->patrimoineModel->updateStatus($pid, 'VENDU');
                $this->patrimoineModel->addHistory($pid, 'VENTE', $_SESSION['user_id'], 'Vente effectuée');

                redirect('ventes', ['action' => 'bon', 'id' => $vid]);
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
        view('agent/vente_form', ['p' => $p, 'clients' => $clients, 'error' => $error]);
    }

    public function bonVente() {
        $id = (int)$_GET['id'];
        $v = $this->transactionModel->getSale($id);
        view('agent/bon_vente', ['v' => $v]);
    }

    // --- Rentals ---
    public function addLocation() {
        $pid = (int)$_GET['id'];
        $p = $this->patrimoineModel->findById($pid);

        if (!$p || $p['etat'] != 'DISPONIBLE') {
            setFlash('error', "Bien non disponible.");
            redirect('patrimoines');
        }

        $clients = $this->clientModel->getAll();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Prepare Transaction Data in Correct Order for SQL
                // SQL: patrimoine_id, client_id, agent_id, date_debut, date_fin, duree, type_duree, loyer_total, statut, reference_bon
                $data = [
                    $pid,
                    $_POST['client_id'],
                    $_SESSION['user_id'],
                    $_POST['date_debut'],
                    $_POST['date_fin'],
                    $_POST['duree'],
                    $_POST['type_duree'],
                    $_POST['loyer_total'],
                    'EN_COURS',
                    'L-' . date('Ymd') . '-' . rand(1000, 9999)
                ];

                $lid = $this->transactionModel->createRental($data);
                
                // Gen Payments
                $date = new DateTime($_POST['date_debut']);
                $amount = $_POST['loyer_total'] / $_POST['duree'];
                
                for($i=1; $i<=$_POST['duree']; $i++) {
                    $this->transactionModel->createPayment([
                        $lid,
                        "Période $i",
                         $date->format('Y-m-d'),
                         $amount,
                         'NON_PAYE'
                    ]);
                    // Increment logic simplified for MVC demo
                    $date->modify('+1 month'); 
                }

                $this->patrimoineModel->updateStatus($pid, 'LOUE');
                $this->patrimoineModel->addHistory($pid, 'LOCATION', $_SESSION['user_id'], 'Location enregistrée');

                redirect('locations', ['action' => 'bon', 'id' => $lid]);
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
        view('agent/location_form', ['p' => $p, 'clients' => $clients, 'error' => $error]);
    }

    public function bonLocation() {
        $id = (int)$_GET['id'];
        $l = $this->transactionModel->getRental($id);
        $paiements = $this->transactionModel->getRentalPayments($id);
        view('agent/bon_location', ['l' => $l, 'paiements' => $paiements]);
    }
}
?>
