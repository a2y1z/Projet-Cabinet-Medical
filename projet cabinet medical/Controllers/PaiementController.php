<?php

require_once __DIR__ . '/../models/Paiement.php';
require_once __DIR__ . '/../models/RendezVous.php';

class PaiementController {
    private $paiementModel;
    private $rdvModel;
    
    public function __construct() {
        $this->paiementModel = new Paiement();
        $this->rdvModel = new RendezVous();
    }
    
    public function index() {
        $paiements = $this->paiementModel->findAll();
        require_once __DIR__ . '/../views/paiement/list.php';
    }
    
    public function apiList() {
        header('Content-Type: application/json');
        $paiements = $this->paiementModel->findAll();
        echo json_encode($paiements);
    }
    
    public function apiListByMedecin() {
        header('Content-Type: application/json');
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            echo json_encode([]);
            return;
        }
        $list = $this->paiementModel->findByMedecin($id);
        echo json_encode($list);
    }
    
    public function add() {
        $rendezvous = $this->rdvModel->findAll();
        require_once __DIR__ . '/../views/paiement/add.php';
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->paiementModel->setIdFacture($_POST['id_facture'] ?? null);
            $this->paiementModel->setMontantPaye($_POST['montant']);
            $this->paiementModel->setDatePaiement($_POST['date_paiement']);
            $this->paiementModel->setModePaiement($_POST['moyen_paiement']);
            $this->paiementModel->setIdRendezVous($_POST['id_rendez_vous'] ?? null);
            $this->paiementModel->createPaiement();
            header('Location: PaiementController.php?success=added');
            exit();
        }
    }
    
    public function edit($id) {
        $paiement = $this->paiementModel->findById($id);
        $rendezvous = $this->rdvModel->findAll();
        require_once __DIR__ . '/../views/paiement/edit.php';
    }
    
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->paiementModel->setIdFacture($_POST['id_facture'] ?? null);
            $this->paiementModel->setMontantPaye($_POST['montant']);
            $this->paiementModel->setDatePaiement($_POST['date_paiement']);
            $this->paiementModel->setModePaiement($_POST['moyen_paiement']);
            $this->paiementModel->setIdRendezVous($_POST['id_rendez_vous'] ?? null);
            $this->paiementModel->updatePaiement($id);
            header('Location: PaiementController.php?success=updated');
            exit();
        }
    }
    
    public function delete($id) {
        $this->paiementModel->delete($id);
        header('Location: PaiementController.php?success=deleted');
        exit();
    }
}

// Dispatcher logic
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    $controller = new PaiementController();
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
