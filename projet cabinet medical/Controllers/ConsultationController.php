<?php

require_once __DIR__ . '/../models/Consultation.php';
require_once __DIR__ . '/../models/Patient.php';
require_once __DIR__ . '/../models/Medecin.php';
require_once __DIR__ . '/../models/DossierMedical.php';

class ConsultationController {
    private $consultationModel;
    private $patientModel;
    private $medecinModel;
    private $dossierModel;
    
    public function __construct() {
        $this->consultationModel = new Consultation();
        $this->patientModel = new Patient();
        $this->medecinModel = new Medecin();
        $this->dossierModel = new DossierMedical();
    }
    
    public function index() {
        $consultations = $this->consultationModel->findAll();
        require_once __DIR__ . '/../views/consultation/list.php';
    }
    
    public function apiList() {
        header('Content-Type: application/json');
        $consultations = $this->consultationModel->findAll();
        echo json_encode($consultations);
    }
    
    public function apiListByPatient() {
        header('Content-Type: application/json');
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            echo json_encode([]);
            return;
        }
        $list = $this->consultationModel->findByPatient($id);
        echo json_encode($list);
    }
    
    public function add() {
        $patients = $this->patientModel->findAll();
        $medecins = $this->medecinModel->findAll();
        // Optionally fetch dossiers if needed, or assume patient selection is enough
        $dossiers = $this->dossierModel->findAll();
        require_once __DIR__ . '/../views/consultation/add.php';
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->consultationModel->setDateConsultation($_POST['date_consultation']);
            $this->consultationModel->setDiagnostic($_POST['diagnostic']);
            $this->consultationModel->setTraitement($_POST['traitement']);
            $this->consultationModel->setRemarque($_POST['remarque']);
            $this->consultationModel->setIdPatient($_POST['id_patient']);
            $this->consultationModel->setIdMedecin($_POST['id_medecin']);
            // If id_dossier_medical is not posted (e.g. handled via patient), we might need logic.
            // For now assume it is posted.
            $this->consultationModel->setIdDossierMedical($_POST['id_dossier_medical']);
            $this->consultationModel->createConsultation();
            header('Location: ConsultationController.php?success=added');
            exit();
        }
    }
    
    public function edit($id) {
        $consultation = $this->consultationModel->findById($id);
        $patients = $this->patientModel->findAll();
        $medecins = $this->medecinModel->findAll();
        $dossiers = $this->dossierModel->findAll();
        require_once __DIR__ . '/../views/consultation/edit.php';
    }
    
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->consultationModel->setDateConsultation($_POST['date_consultation']);
            $this->consultationModel->setDiagnostic($_POST['diagnostic']);
            $this->consultationModel->setTraitement($_POST['traitement']);
            $this->consultationModel->setRemarque($_POST['remarque']);
            $this->consultationModel->setIdPatient($_POST['id_patient']);
            $this->consultationModel->setIdMedecin($_POST['id_medecin']);
            $this->consultationModel->setIdDossierMedical($_POST['id_dossier_medical']);
            $this->consultationModel->updateConsultation($id);
            header('Location: ConsultationController.php?success=updated');
            exit();
        }
    }
    
    public function delete($id) {
        $this->consultationModel->delete($id);
        header('Location: ConsultationController.php?success=deleted');
        exit();
    }
}

// Dispatcher logic
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    $controller = new ConsultationController();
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
