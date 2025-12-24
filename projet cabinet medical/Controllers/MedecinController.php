<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Medecin.php';

class MedecinController extends Controller {
    private $medecinModel;
    
    public function __construct() {
        $this->medecinModel = new Medecin();
    }
    
    public function index() {
        $medecins = $this->medecinModel->findAll();
        $this->view('medecin/list', ['medecins' => $medecins]);
    }
    
    public function apiList() {
        header('Content-Type: application/json');
        $medecins = $this->medecinModel->findAll();
        echo json_encode($medecins);
    }
    
    public function add() {
        $this->view('medecin/add');
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->medecinModel->setNom($_POST['nom']);
            $this->medecinModel->setPrenom($_POST['prenom']);
            $this->medecinModel->setSpecialite($_POST['specialite']);
            $this->medecinModel->setTelephone($_POST['telephone']);
            $this->medecinModel->setMail($_POST['mail']);
            $this->medecinModel->setMatricule($_POST['matricule']);
            $this->medecinModel->setMotDePasse($_POST['mot_de_passe']);
            $this->medecinModel->createMedecin();
            $this->redirect('Controllers/MedecinController.php?success=added');
        }
    }
    
    public function edit($id) {
        $medecin = $this->medecinModel->findById($id);
        $this->view('medecin/edit', ['medecin' => $medecin]);
    }
    
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->medecinModel->setNom($_POST['nom']);
            $this->medecinModel->setPrenom($_POST['prenom']);
            $this->medecinModel->setSpecialite($_POST['specialite']);
            $this->medecinModel->setTelephone($_POST['telephone']);
            $this->medecinModel->setMail($_POST['mail']);
            $this->medecinModel->updateMedecin($id);
            $this->redirect('Controllers/MedecinController.php?success=updated');
        }
    }
    
    public function delete($id) {
        $this->medecinModel->delete($id);
        $this->redirect('Controllers/MedecinController.php?success=deleted');
    }
}

// Dispatcher logic
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    $controller = new MedecinController();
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
