<?php
// app/Controllers/PaymentController.php

class PaymentController {
    private $transactionModel;

    public function __construct() {
        $this->transactionModel = new Transaction();
    }

    public function index() {
        $filter = isset($_GET['filter']) ? $_GET['filter'] : 'NON_PAYE';
        $paiements = $this->transactionModel->getPayments($filter);
        view('agent/paiements', ['paiements' => $paiements, 'filter' => $filter]);
    }

    public function process() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)$_POST['pay_id'];
            $mode = $_POST['mode_paiement'];
            $this->transactionModel->pay($id, $mode);
            setFlash('success', "Paiement validé.");
        }
        redirect('paiements');
    }
}
?>
