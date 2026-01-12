<?php
// app/Controllers/PatrimoineController.php

class PatrimoineController {
    private $patrimoineModel;

    public function __construct() {
        $this->patrimoineModel = new Patrimoine();
    }

    public function index() {
        $patrimoines = $this->patrimoineModel->getAll();
        view('agent/patrimoines', ['patrimoines' => $patrimoines]);
    }

    public function view() {
        $id = (int)$_GET['id'];
        $p = $this->patrimoineModel->findDetails($id);
        $history = $this->patrimoineModel->getHistory($id);
        
        $transaction = null;
        if ($p['etat'] === 'VENDU') {
            $tm = new Transaction();
            $transaction = $tm->getSaleByAssetId($id);
        } elseif ($p['etat'] === 'LOUE') {
            $tm = new Transaction();
            $transaction = $tm->getRentalByAssetId($id);
        }

        view('agent/patrimoine_view', ['p' => $p, 'history' => $history, 'transaction' => $transaction]);
    }

    public function add() {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_POST['code_patrimoine']) || empty($_POST['nom'])) {
                $error = "Champs obligatoires manquants.";
            } else {
                try {
                    // Prepare data in exact order for Model::create
                    // SQL: code, nom, type, adresse, quartier, surface, prix, desc, date, valeur, agent
                    $data = [
                        $_POST['code_patrimoine'],
                        $_POST['nom'],
                        $_POST['type'],
                        $_POST['adresse'],
                        $_POST['quartier'],
                        $_POST['surface'],
                        $_POST['prix_base'],
                        $_POST['description'],
                        $_POST['date_acquisition'] ?: null,
                        $_POST['valeur_estimee'] ?: null,
                        $_SESSION['user_id'] // agent_responsable_id
                    ];

                    $id = $this->patrimoineModel->create($data);
                    $this->patrimoineModel->addHistory($id, 'CREATION', $_SESSION['user_id'], 'Création du patrimoine');
                    setFlash('success', "Patrimoine ajouté.");
                    redirect('patrimoines');
                } catch (Exception $e) {
                    $error = "Erreur: " . $e->getMessage();
                }
            }
        }
        view('agent/patrimoine_form', ['error' => $error]);
    }

    public function edit() {
        $id = (int)$_GET['id'];
        $p = $this->patrimoineModel->findById($id);
        
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
             try {
                // Prepare data for Model::update
                // SQL: nom, type, adresse, quartier, surface, prix, desc, date, valeur, etat
                $data = [
                    $_POST['nom'],
                    $_POST['type'],
                    $_POST['adresse'],
                    $_POST['quartier'],
                    $_POST['surface'],
                    $_POST['prix_base'],
                    $_POST['description'],
                    $_POST['date_acquisition'] ?: null,
                    $_POST['valeur_estimee'] ?: null,
                    $_POST['etat']
                ];

                $this->patrimoineModel->update($id, $data);
                $this->patrimoineModel->addHistory($id, 'MODIFICATION', $_SESSION['user_id'], 'Mise à jour');
                setFlash('success', "Patrimoine modifié.");
                redirect('patrimoines');
            } catch (Exception $e) {
                $error = "Erreur: " . $e->getMessage();
            }
        }
        view('agent/patrimoine_form', ['p' => $p, 'error' => $error]);
    }

    public function delete() {
        $id = (int)$_GET['id'];
        // Ideally check for sales/rentals dependency here using TransactionModel
        // For now, assuming basic delete
        $this->patrimoineModel->delete($id);
        setFlash('success', "Patrimoine supprimé.");
        redirect('patrimoines');
    }
}
?>
