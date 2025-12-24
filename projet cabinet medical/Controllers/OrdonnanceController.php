<?php

require_once __DIR__ . '/../models/Ordonnance.php';
require_once __DIR__ . '/../models/Consultation.php';
require_once __DIR__ . '/../models/Medecin.php';

class OrdonnanceController {
    private $ordonnanceModel;
    private $consultationModel;
    private $medecinModel;
    
    public function __construct() {
        $this->ordonnanceModel = new Ordonnance();
        $this->consultationModel = new Consultation();
        $this->medecinModel = new Medecin();
    }
    
    public function index() {
        $ordonnances = $this->ordonnanceModel->findAll();
        require_once __DIR__ . '/../views/ordonnance/list.php';
    }
    
    public function add() {
        $consultations = $this->consultationModel->findAll();
        $medecins = $this->medecinModel->findAll();
        require_once __DIR__ . '/../views/ordonnance/add.php';
    }
    
    public function apiList() {
        header('Content-Type: application/json');
        $ordonnances = $this->ordonnanceModel->findAll();
        echo json_encode($ordonnances);
    }
    
    public function apiListByPatient() {
        header('Content-Type: application/json');
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            echo json_encode([]);
            return;
        }
        $list = $this->ordonnanceModel->findByPatient($id);
        echo json_encode($list);
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->ordonnanceModel->setDateOrdonnance($_POST['date_ordonnance']);
            $this->ordonnanceModel->setMedicaments($_POST['medicaments']);
            $this->ordonnanceModel->setExamenAFaire($_POST['examen_a_faire']);
            $this->ordonnanceModel->setIdConsultation($_POST['id_consultation']);
            $this->ordonnanceModel->setIdMedecin($_POST['id_medecin']);
            $this->ordonnanceModel->createOrdonnance();
            header('Location: list.php?success=added');
            exit();
        }
    }
    
    public function edit($id) {
        $ordonnance = $this->ordonnanceModel->findById($id);
        $consultations = $this->consultationModel->findAll();
        $medecins = $this->medecinModel->findAll();
        require_once __DIR__ . '/../views/ordonnance/edit.php';
    }
    
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->ordonnanceModel->setDateOrdonnance($_POST['date_ordonnance']);
            $this->ordonnanceModel->setMedicaments($_POST['medicaments']);
            $this->ordonnanceModel->setExamenAFaire($_POST['examen_a_faire']);
            $this->ordonnanceModel->setIdConsultation($_POST['id_consultation']);
            $this->ordonnanceModel->setIdMedecin($_POST['id_medecin']);
            $this->ordonnanceModel->updateOrdonnance($id);
            header('Location: OrdonnanceController.php?success=updated');
            exit();
        }
    }
    
    public function delete($id) {
        $this->ordonnanceModel->delete($id);
        header('Location: OrdonnanceController.php?success=deleted');
        exit();
    }
}

// Dispatcher logic
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    $controller = new OrdonnanceController();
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
