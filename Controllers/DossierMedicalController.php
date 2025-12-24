<?php

require_once __DIR__ . '/../models/DossierMedical.php';
require_once __DIR__ . '/../models/Patient.php';

class DossierMedicalController {
    private $dossierModel;
    private $patientModel;
    
    public function __construct() {
        $this->dossierModel = new DossierMedical();
        $this->patientModel = new Patient();
    }
    
    public function index() {
        $dossiers = $this->dossierModel->findAll();
        require_once __DIR__ . '/../views/dossier_medical/list.php';
    }
    
    public function apiList() {
        header('Content-Type: application/json');
        $dossiers = $this->dossierModel->findAll();
        echo json_encode($dossiers);
    }
    
    public function apiGetByPatient() {
        header('Content-Type: application/json');
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            echo json_encode(['error' => 'missing_id']);
            return;
        }
        $dossier = $this->dossierModel->findByPatient($id);
        echo json_encode($dossier ?: null);
    }
    
    public function add() {
        $patients = $this->patientModel->findAll();
        require_once __DIR__ . '/../views/dossier_medical/add.php';
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->dossierModel->setIdPatient($_POST['id_patient']);
            $this->dossierModel->setHistorique($_POST['historique']);
            $this->dossierModel->setAllergies($_POST['allergies']);
            $this->dossierModel->setMaladiesChroniques($_POST['maladies_chroniques']);
            $this->dossierModel->createDossierMedical();
            header('Location: DossierMedicalController.php?success=added');
            exit();
        }
    }
    
    public function edit($id) {
        $dossier = $this->dossierModel->findById($id);
        $patients = $this->patientModel->findAll();
        require_once __DIR__ . '/../views/dossier_medical/edit.php';
    }
    
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->dossierModel->setIdPatient($_POST['id_patient']);
            $this->dossierModel->setHistorique($_POST['historique']);
            $this->dossierModel->setAllergies($_POST['allergies']);
            $this->dossierModel->setMaladiesChroniques($_POST['maladies_chroniques']);
            $this->dossierModel->updateDossierMedical($id);
            header('Location: DossierMedicalController.php?success=updated');
            exit();
        }
    }
    
    public function delete($id) {
        $this->dossierModel->delete($id);
        header('Location: DossierMedicalController.php?success=deleted');
        exit();
    }
}

// Dispatcher logic
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    $controller = new DossierMedicalController();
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
