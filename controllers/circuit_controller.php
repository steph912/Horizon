<?php

require_once __DIR__.'/../models/circuit_models.php';

class CircuitController {
    private $model;

    public function __construct($db) {
        $this->model = new CircuitModel($db);
    }

    public function handleFilterRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $city = $_POST['city'];
            $startDate = $_POST['start_date'];
            $endDate = $_POST['end_date'];
            $hebergementType = $_POST['hebergement_type'];
            $activities = $_POST['activities'] ?? [];

            $offers = $this->model->getOffers($city, $startDate, $endDate, $hebergementType, $activities);

            return $offers;
        }

        return [];
    }
}

require_once __DIR__."/../views/circuit_view.php";