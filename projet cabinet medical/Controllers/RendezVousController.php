<?php

require_once __DIR__ . '/../models/RendezVous.php';
require_once __DIR__ . '/../models/Patient.php';
require_once __DIR__ . '/../models/Medecin.php';

class RendezVousController {
    private $rdvModel;
    private $patientModel;
    private $medecinModel;
    
    public function __construct() {
        $this->rdvModel = new RendezVous();
        $this->patientModel = new Patient();
        $this->medecinModel = new Medecin();
    }
    
    public function index() {
        $rendezvous = $this->rdvModel->findAll();
        require_once __DIR__ . '/../views/rendezvous/list.php';
    }
    
    public function apiListByMedecin() {
        header('Content-Type: application/json');
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if (!$id) {
            echo json_encode([]);
            return;
        }
        $list = $this->rdvModel->findByMedecin($id);
        echo json_encode($list);
    }
    
    public function apiListByPatient() {
        header('Content-Type: application/json');
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if (!$id) {
            echo json_encode([]);
            return;
        }
        $list = $this->rdvModel->findByPatient($id);
        echo json_encode($list);
    }
    
    public function add() {
        $patients = $this->patientModel->findAll();
        $medecins = $this->medecinModel->findAll();
        require_once __DIR__ . '/../views/rendezvous/add.php';
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->rdvModel->setDate($_POST['date']);
            $this->rdvModel->setHeure($_POST['heure']);
            $this->rdvModel->setStatutRdv($_POST['statut_rdv']);
            $this->rdvModel->setIdPatient($_POST['id_patient']);
            $this->rdvModel->setIdMedecin($_POST['id_medecin']);
            $this->rdvModel->createRendezVous();
            header('Location: RendezVousController.php?success=added');
            exit();
        }
    }
    
    public function edit($id) {
        $rdv = $this->rdvModel->findById($id);
        $patients = $this->patientModel->findAll();
        $medecins = $this->medecinModel->findAll();
        require_once __DIR__ . '/../views/rendezvous/edit.php';
    }
    
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->rdvModel->setDate($_POST['date']);
            $this->rdvModel->setHeure($_POST['heure']);
            $this->rdvModel->setStatutRdv($_POST['statut_rdv']);
            $this->rdvModel->setIdPatient($_POST['id_patient']);
            $this->rdvModel->setIdMedecin($_POST['id_medecin']);
            $this->rdvModel->updateRendezVous($id);
            header('Location: RendezVousController.php?success=updated');
            exit();
        }
    }
    
    public function delete($id) {
        $this->rdvModel->delete($id);
        header('Location: RendezVousController.php?success=deleted');
        exit();
    }
}

// Dispatcher logic
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    $controller = new RendezVousController();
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
