<?php

require_once __DIR__ . '/../models/Soin.php';
require_once __DIR__ . '/../models/Consultation.php';

class SoinController {
    private $soinModel;
    private $consultationModel;
    
    public function __construct() {
        $this->soinModel = new Soin();
        $this->consultationModel = new Consultation();
    }
    
    public function index() {
        $soins = $this->soinModel->findAll();
        require_once __DIR__ . '/../views/soin/list.php';
    }
    
    public function add() {
        $consultations = $this->consultationModel->findAll();
        require_once __DIR__ . '/../views/soin/add.php';
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->soinModel->setNomSoin($_POST['nom_soin']);
            $this->soinModel->setDescription($_POST['description']);
            $this->soinModel->setPrix($_POST['prix']);
            $this->soinModel->setIdConsultation($_POST['id_consultation']);
            $this->soinModel->createSoin();
            header('Location: SoinController.php?success=added');
            exit();
        }
    }
    
    public function edit($id) {
        $soin = $this->soinModel->findById($id);
        $consultations = $this->consultationModel->findAll();
        require_once __DIR__ . '/../views/soin/edit.php';
    }
    
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->soinModel->setNomSoin($_POST['nom_soin']);
            $this->soinModel->setDescription($_POST['description']);
            $this->soinModel->setPrix($_POST['prix']);
            $this->soinModel->setIdConsultation($_POST['id_consultation']);
            $this->soinModel->updateSoin($id);
            header('Location: SoinController.php?success=updated');
            exit();
        }
    }
    
    public function delete($id) {
        $this->soinModel->delete($id);
        header('Location: SoinController.php?success=deleted');
        exit();
    }
}

// Dispatcher logic
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    $controller = new SoinController();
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
