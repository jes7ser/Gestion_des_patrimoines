<?php
// app/Controllers/AgentController.php

class AgentController {
    private $patrimoineModel;

    public function __construct() {
        $this->patrimoineModel = new Patrimoine();
    }

    public function dashboard() {
        $stats = $this->patrimoineModel->stats();
        view('agent/dashboard', ['stats' => $stats]);
    }

    public function history() {
        $logs = $this->patrimoineModel->getGlobalHistory();
        view('agent/history', ['logs' => $logs]);
    }
}
?>
