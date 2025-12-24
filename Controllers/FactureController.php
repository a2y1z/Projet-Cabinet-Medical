<?php

require_once __DIR__ . '/../models/Facture.php';
require_once __DIR__ . '/../models/Consultation.php';

class FactureController {
    private $factureModel;
    private $consultationModel;
    
    public function __construct() {
        $this->factureModel = new Facture();
        $this->consultationModel = new Consultation();
    }
    
    public function index() {
        $factures = $this->factureModel->findAll();
        require_once __DIR__ . '/../views/facture/list.php';
    }
    
    public function add() {
        $consultations = $this->consultationModel->findAll();
        require_once __DIR__ . '/../views/facture/add.php';
    }
    
    public function apiListByPatient() {
        header('Content-Type: application/json');
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            echo json_encode([]);
            return;
        }
        $list = $this->factureModel->findByPatient($id);
        echo json_encode($list);
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->factureModel->setIdConsultation($_POST['id_consultation']);
            $this->factureModel->setDateFacture($_POST['date_facture']);
            $this->factureModel->setMontantTotal($_POST['montant_total']);
            $this->factureModel->setStatut($_POST['statut']);
            $this->factureModel->createFacture();
            header('Location: FactureController.php?success=added');
            exit();
        }
    }
    
    public function edit($id) {
        $facture = $this->factureModel->findById($id);
        $consultations = $this->consultationModel->findAll();
        require_once __DIR__ . '/../views/facture/edit.php';
    }
    
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->factureModel->setIdConsultation($_POST['id_consultation']);
            $this->factureModel->setDateFacture($_POST['date_facture']);
            $this->factureModel->setMontantTotal($_POST['montant_total']);
            $this->factureModel->setStatut($_POST['statut']);
            $this->factureModel->updateFacture($id);
            header('Location: FactureController.php?success=updated');
            exit();
        }
    }
    
    public function delete($id) {
        $this->factureModel->delete($id);
        header('Location: FactureController.php?success=deleted');
        exit();
    }
}

// Dispatcher logic
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    $controller = new FactureController();
    if (isset($_GET['action'])) {
        $action = $_GET['action'];
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if (method_exists($controller, $action)) {
            if ($id) {
                $controller->$action($id);
            } else {
                $controller->$action();
            }
        } else {
            $controller->index();
        }
    } else {
        $controller->index();
    }
}
?>
