<?php
require_once __DIR__ . '/../models/Patient.php';

class PatientController {
    private $patientModel;
    
    public function __construct() {
        $this->patientModel = new Patient();
    }
    
    public function index() {
        $patients = $this->patientModel->findAll();
        require_once __DIR__ . '/../views/patient/list.php';
    }
    
    public function add() {
        require_once __DIR__ . '/../views/patient/add.php';
    }
    
    public function apiList() {
        header('Content-Type: application/json');
        $patients = $this->patientModel->findAll();
        echo json_encode($patients);
    }
    
    public function apiGet() {
        header('Content-Type: application/json');
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            echo json_encode(['error' => 'missing_id']);
            return;
        }
        $patient = $this->patientModel->findById($id);
        echo json_encode($patient ?: null);
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->patientModel->setNom($_POST['nom']);
            $this->patientModel->setPrenom($_POST['prenom']);
            $this->patientModel->setDateDeNaissance($_POST['date_de_naissance']);
            $this->patientModel->setAdresse($_POST['adresse']);
            $this->patientModel->setTelephone($_POST['telephone']);
            $this->patientModel->setMail($_POST['mail']);
            $this->patientModel->createPatient();
            header('Location: PatientController.php?action=index&success=added');
            exit();
        }
    }
    
    public function edit($id) {
        $patient = $this->patientModel->findById($id);
        require_once __DIR__ . '/../views/patient/edit.php';
    }
    
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->patientModel->setNom($_POST['nom']);
            $this->patientModel->setPrenom($_POST['prenom']);
            $this->patientModel->setDateDeNaissance($_POST['date_de_naissance']);
            $this->patientModel->setAdresse($_POST['adresse']);
            $this->patientModel->setTelephone($_POST['telephone']);
            $this->patientModel->setMail($_POST['mail']);
            $this->patientModel->updatePatient($id);
            header('Location: PatientController.php?action=index&success=updated');
            exit();
        }
    }
    
    public function delete($id) {
        $this->patientModel->delete($id);
        header('Location: PatientController.php?action=index&success=deleted');
        exit();
    }
}

// Dispatcher logic
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    $controller = new PatientController();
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
