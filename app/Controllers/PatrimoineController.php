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

    private function getBaseData($post) {
        return [
            $post['nom'],
            $post['type'],
            $post['adresse'],
            $post['quartier'],
            $post['surface'],
            $post['prix_base'],
            $post['description'],
            $post['date_acquisition'] ?: null,
            $post['valeur_estimee'] ?: null
        ];
    }

    public function add() {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_POST['code_patrimoine']) || empty($_POST['nom'])) {
                $error = "Champs obligatoires manquants.";
            } else {
                try {
                    $data = array_merge([$_POST['code_patrimoine']], $this->getBaseData($_POST), [$_SESSION['user_id']]);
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
                $data = array_merge($this->getBaseData($_POST), [$_POST['etat']]);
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
