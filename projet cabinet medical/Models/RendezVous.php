<?php

require_once __DIR__ . '/Model.php';

class RendezVous extends Model {
    private $id_rendez_vous;
    private $date;
    private $heure;
    private $statut_rdv;
    private $id_patient;
    private $id_medecin;
    
    public function __construct() {
        parent::__construct();
        $this->table = 'rendez_vous';
        $this->primaryKey = 'id_Rendez_vous';
    }
    
    // GETTERS
    public function getIdRendezVous() { return $this->id_rendez_vous; }
    public function getDate() { return $this->date; }
    public function getHeure() { return $this->heure; }
    public function getStatutRdv() { return $this->statut_rdv; }
    public function getIdPatient() { return $this->id_patient; }
    public function getIdMedecin() { return $this->id_medecin; }
    
    // SETTERS
    public function setIdRendezVous($id) { $this->id_rendez_vous = $id; }
    public function setDate($date) { $this->date = $date; }
    public function setHeure($heure) { $this->heure = $heure; }
    public function setStatutRdv($statut) { $this->statut_rdv = $statut; }
    public function setIdPatient($id) { $this->id_patient = $id; }
    public function setIdMedecin($id) { $this->id_medecin = $id; }
    
    public function createRendezVous() {
        $data = [
            'Date' => $this->date,
            'Heure' => $this->heure,
            'statut_rdv' => $this->statut_rdv,
            'id_Patient' => $this->id_patient,
            'id_Médecin' => $this->id_medecin
        ];
        return parent::create($data);
    }
    
    public function updateRendezVous($id) {
        $data = [
            'Date' => $this->date,
            'Heure' => $this->heure,
            'statut_rdv' => $this->statut_rdv,
            'id_Patient' => $this->id_patient,
            'id_Médecin' => $this->id_medecin
        ];
        return parent::update($id, $data);
    }
    
    // POLYMORPHISME : findAll() avec JOIN
    public function findAll() {
        $sql = "SELECT 
                    r.`id_Rendez_vous` AS id_rendez_vous,
                    r.`Date` AS date_rendez_vous,
                    r.`Heure` AS heure,
                    r.`statut_rdv` AS statut_rdv,
                    r.`id_Patient` AS id_patient,
                    r.`id_Médecin` AS id_medecin,
                    p.`Nom` AS patient_nom, 
                    p.`Prénom` AS patient_prenom,
                    m.`Nom` AS medecin_nom, 
                    m.`Prénom` AS medecin_prenom
                FROM {$this->table} r
                INNER JOIN patient p ON r.`id_Patient` = p.`id_Patient`
                INNER JOIN medecin m ON r.`id_Médecin` = m.`id_Médecin`
                ORDER BY r.`Date` DESC, r.`Heure` DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // MÉTHODE SPÉCIFIQUE
    public function findByMedecin($id_medecin) {
        $sql = "SELECT 
                    r.`id_Rendez_vous` AS id_rendez_vous,
                    r.`Date` AS date_rendez_vous,
                    r.`Heure` AS heure,
                    r.`statut_rdv` AS statut_rdv,
                    p.`Nom` AS patient_nom, 
                    p.`Prénom` AS patient_prenom
                FROM {$this->table} r
                INNER JOIN patient p ON r.`id_Patient` = p.`id_Patient`
                WHERE r.`id_Médecin` = ?
                ORDER BY r.`Date` DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_medecin]);
        return $stmt->fetchAll();
    }
    
    public function findByPatient($id_patient) {
        $sql = "SELECT 
                    r.`id_Rendez_vous` AS id_rendez_vous,
                    r.`Date` AS date_rendez_vous,
                    r.`Heure` AS heure,
                    r.`statut_rdv` AS statut_rdv,
                    m.`Nom` AS medecin_nom, 
                    m.`Prénom` AS medecin_prenom
                FROM {$this->table} r
                INNER JOIN medecin m ON r.`id_Médecin` = m.`id_Médecin`
                WHERE r.`id_Patient` = ?
                ORDER BY r.`Date` DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_patient]);
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $sql = "SELECT 
                    r.`id_Rendez_vous` AS id_rendez_vous,
                    r.`Date` AS date_rendez_vous,
                    r.`Heure` AS heure,
                    r.`statut_rdv` AS statut_rdv,
                    r.`id_Patient` AS id_patient,
                    r.`id_Médecin` AS id_medecin
                FROM {$this->table} r
                WHERE r.`id_Rendez_vous` = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}

?>
