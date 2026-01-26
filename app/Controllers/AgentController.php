<?php
// app/Controllers/AgentController.php

class AgentController {
    private $patrimoineModel;

    public function __construct() {
        $this->patrimoineModel = new Patrimoine();
    }

    public function dashboard() {
        $stats = $this->patrimoineModel->stats();
        $activity = $this->patrimoineModel->getMonthlyActivity();
        view('agent/dashboard', ['stats' => $stats, 'activity' => $activity]);
    }


}
?>
