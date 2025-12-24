<?php

require_once __DIR__ . '/Model.php';

class DossierMedical extends Model {
    private $id_dossier_medical;
    private $id_patient;
    private $historique;
    private $allergies;
    private $maladies_chroniques;
    
    public function __construct() {
        parent::__construct();
        $this->table = 'dossier_medical';
        $this->primaryKey = 'id_Dossier_médical';
    }
    
    // GETTERS
    public function getIdDossierMedical() { return $this->id_dossier_medical; }
    public function getIdPatient() { return $this->id_patient; }
    public function getHistorique() { return $this->historique; }
    public function getAllergies() { return $this->allergies; }
    public function getMaladiesChroniques() { return $this->maladies_chroniques; }
    
    // SETTERS
    public function setIdDossierMedical($id) { $this->id_dossier_medical = $id; }
    public function setIdPatient($id) { $this->id_patient = $id; }
    public function setHistorique($hist) { $this->historique = $hist; }
    public function setAllergies($all) { $this->allergies = $all; }
    public function setMaladiesChroniques($mal) { $this->maladies_chroniques = $mal; }
    
    public function createDossier() {
        $data = [
            'id_Patient' => $this->id_patient,
            'Historique' => $this->historique,
            'Allergies' => $this->allergies,
            'maladies_chroniques' => $this->maladies_chroniques
        ];
        return parent::create($data);
    }
    
    public function updateDossier($id) {
        $data = [
            'id_Patient' => $this->id_patient,
            'Historique' => $this->historique,
            'Allergies' => $this->allergies,
            'maladies_chroniques' => $this->maladies_chroniques
        ];
        return parent::update($id, $data);
    }
    
    // MÉTHODE SPÉCIFIQUE
    public function findByPatient($id_patient) {
        $sql = "SELECT 
                    `id_Dossier_médical` AS id_dossier_medical,
                    `id_Patient` AS id_patient,
                    `Historique` AS historique,
                    `Allergies` AS allergies,
                    `maladies_chroniques` AS maladies_chroniques
                FROM {$this->table} 
                WHERE `id_Patient` = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_patient]);
        return $stmt->fetch();
    }
    
    public function findById($id) {
        $sql = "SELECT 
                    `id_Dossier_médical` AS id_dossier_medical,
                    `id_Patient` AS id_patient,
                    `Historique` AS historique,
                    `Allergies` AS allergies,
                    `maladies_chroniques` AS maladies_chroniques
                FROM {$this->table}
                WHERE `id_Dossier_médical` = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // POLYMORPHISME : Redéfinition de findAll() avec JOIN
    public function findAll() {
        $sql = "SELECT 
                    dm.`id_Dossier_médical` AS id_dossier_medical,
                    dm.`id_Patient` AS id_patient,
                    dm.`Historique` AS historique,
                    dm.`Allergies` AS allergies,
                    dm.`maladies_chroniques` AS maladies_chroniques,
                    p.`Nom` AS patient_nom,
                    p.`Prénom` AS patient_prenom
                FROM {$this->table} dm
                INNER JOIN patient p ON dm.`id_Patient` = p.`id_Patient`
                ORDER BY p.`Nom` ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function createDossierMedical() { return $this->createDossier(); }
    public function updateDossierMedical($id) { return $this->updateDossier($id); }
}

?>
