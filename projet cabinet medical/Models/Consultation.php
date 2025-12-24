<?php

require_once __DIR__ . '/Model.php';

class Consultation extends Model {
    private $id_consultation;
    private $date_consultation;
    private $diagnostic;
    private $traitement;
    private $remarque;
    private $id_patient;
    private $id_medecin;
    private $id_dossier_medical;
    
    public function __construct() {
        parent::__construct();
        $this->table = 'consultation';
        $this->primaryKey = 'id_Consultation';
    }
    
    // GETTERS
    public function getIdConsultation() { return $this->id_consultation; }
    public function getDateConsultation() { return $this->date_consultation; }
    public function getDiagnostic() { return $this->diagnostic; }
    public function getTraitement() { return $this->traitement; }
    public function getRemarque() { return $this->remarque; }
    public function getIdPatient() { return $this->id_patient; }
    public function getIdMedecin() { return $this->id_medecin; }
    public function getIdDossierMedical() { return $this->id_dossier_medical; }
    
    // SETTERS
    public function setIdConsultation($id) { $this->id_consultation = $id; }
    public function setDateConsultation($date) { $this->date_consultation = $date; }
    public function setDiagnostic($diag) { $this->diagnostic = $diag; }
    public function setTraitement($trait) { $this->traitement = $trait; }
    public function setRemarque($rem) { $this->remarque = $rem; }
    public function setIdPatient($id) { $this->id_patient = $id; }
    public function setIdMedecin($id) { $this->id_medecin = $id; }
    public function setIdDossierMedical($id) { $this->id_dossier_medical = $id; }
    
    public function createConsultation() {
        $data = [
            'Date_Consultation' => $this->date_consultation,
            'Diagnostic' => $this->diagnostic,
            'Traitement' => $this->traitement,
            'remarque' => $this->remarque,
            'id_Patient' => $this->id_patient,
            'id_Médecin' => $this->id_medecin,
            'id_Dossier_médical' => $this->id_dossier_medical
        ];
        return parent::create($data);
    }
    
    public function updateConsultation($id) {
        $data = [
            'Date_Consultation' => $this->date_consultation,
            'Diagnostic' => $this->diagnostic,
            'Traitement' => $this->traitement,
            'remarque' => $this->remarque,
            'id_Patient' => $this->id_patient,
            'id_Médecin' => $this->id_medecin,
            'id_Dossier_médical' => $this->id_dossier_medical
        ];
        return parent::update($id, $data);
    }
    
    // POLYMORPHISME
    public function findAll() {
        $sql = "SELECT 
                    c.`id_Consultation` AS id_consultation,
                    c.`Date_Consultation` AS date_consultation,
                    c.`Diagnostic` AS diagnostic,
                    c.`Traitement` AS traitement,
                    c.`remarque` AS remarque,
                    c.`id_Patient` AS id_patient,
                    c.`id_Médecin` AS id_medecin,
                    c.`id_Dossier_médical` AS id_dossier_medical,
                    p.`Nom` AS patient_nom, 
                    p.`Prénom` AS patient_prenom,
                    m.`Nom` AS medecin_nom, 
                    m.`Prénom` AS medecin_prenom
                FROM {$this->table} c
                INNER JOIN patient p ON c.`id_Patient` = p.`id_Patient`
                INNER JOIN medecin m ON c.`id_Médecin` = m.`id_Médecin`
                ORDER BY c.`Date_Consultation` DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $sql = "SELECT 
                    c.`id_Consultation` AS id_consultation,
                    c.`Date_Consultation` AS date_consultation,
                    c.`Diagnostic` AS diagnostic,
                    c.`Traitement` AS traitement,
                    c.`remarque` AS remarque,
                    c.`id_Patient` AS id_patient,
                    c.`id_Médecin` AS id_medecin,
                    c.`id_Dossier_médical` AS id_dossier_medical
                FROM {$this->table} c
                WHERE c.`id_Consultation` = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function findByPatient($id_patient) {
        $sql = "SELECT 
                    c.`id_Consultation` AS id_consultation,
                    c.`Date_Consultation` AS date_consultation,
                    c.`Diagnostic` AS diagnostic,
                    c.`Traitement` AS traitement,
                    c.`remarque` AS remarque,
                    m.`Nom` AS medecin_nom, 
                    m.`Prénom` AS medecin_prenom
                FROM {$this->table} c
                INNER JOIN medecin m ON c.`id_Médecin` = m.`id_Médecin`
                WHERE c.`id_Patient` = ?
                ORDER BY c.`Date_Consultation` DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_patient]);
        return $stmt->fetchAll();
    }
}

?>
