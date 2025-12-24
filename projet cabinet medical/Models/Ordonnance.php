<?php

require_once __DIR__ . '/Model.php';

class Ordonnance extends Model {
    private $id_ordonnance;
    private $date_ordonnance;
    private $medicaments;
    private $examen_a_faire;
    private $duree_traitement;
    private $id_consultation;
    private $id_medecin;
    
    public function __construct() {
        parent::__construct();
        $this->table = 'ordonnance';
        $this->primaryKey = 'id_Ordonnance';
    }
    
    // GETTERS & SETTERS
    public function getIdOrdonnance() { return $this->id_ordonnance; }
    public function setIdOrdonnance($id) { $this->id_ordonnance = $id; }
    public function getDateOrdonnance() { return $this->date_ordonnance; }
    public function setDateOrdonnance($date) { $this->date_ordonnance = $date; }
    public function getMedicaments() { return $this->medicaments; }
    public function setMedicaments($med) { $this->medicaments = $med; }
    public function getExamenAFaire() { return $this->examen_a_faire; }
    public function setExamenAFaire($ex) { $this->examen_a_faire = $ex; }
    public function getDureeTraitement() { return $this->duree_traitement; }
    public function setDureeTraitement($duree) { $this->duree_traitement = $duree; }
    public function getIdConsultation() { return $this->id_consultation; }
    public function setIdConsultation($id) { $this->id_consultation = $id; }
    public function getIdMedecin() { return $this->id_medecin; }
    public function setIdMedecin($id) { $this->id_medecin = $id; }
    
    
    public function updateOrdonnance($id) {
        $data = [
            'Date_Ordonnance' => $this->date_ordonnance,
            'Médicament' => $this->medicaments,
            'Examen_à_faire' => $this->examen_a_faire,
            'id_Consultation' => $this->id_consultation,
            'id_Médecin' => $this->id_medecin
        ];
        return parent::update($id, $data);
    }

    public function createOrdonnance() {
        $data = [
            'Date_Ordonnance' => $this->date_ordonnance,
            'Médicament' => $this->medicaments,
            'Examen_à_faire' => $this->examen_a_faire,
            'id_Consultation' => $this->id_consultation,
            'id_Médecin' => $this->id_medecin
        ];
        return parent::create($data);
    }

    public function findAll() {
        $sql = "SELECT 
                    o.`id_Ordonnance` AS id_ordonnance,
                    o.`Date_Ordonnance` AS date_ordonnance,
                    o.`Médicament` AS medicaments,
                    o.`Examen_à_faire` AS examen_a_faire,
                    o.`id_Consultation` AS id_consultation,
                    o.`id_Médecin` AS id_medecin
                FROM {$this->table} o
                ORDER BY o.`Date_Ordonnance` DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $sql = "SELECT 
                    o.`id_Ordonnance` AS id_ordonnance,
                    o.`Date_Ordonnance` AS date_ordonnance,
                    o.`Médicament` AS medicaments,
                    o.`Examen_à_faire` AS examen_a_faire,
                    o.`id_Consultation` AS id_consultation,
                    o.`id_Médecin` AS id_medecin
                FROM {$this->table} o
                WHERE o.`id_Ordonnance` = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function findByPatient($id_patient) {
        $sql = "SELECT 
                    o.`id_Ordonnance` AS id_ordonnance,
                    o.`Date_Ordonnance` AS date_ordonnance,
                    o.`Médicament` AS medicaments,
                    o.`Examen_à_faire` AS examen_a_faire,
                    m.`Nom` AS medecin_nom, 
                    m.`Prénom` AS medecin_prenom
                FROM {$this->table} o
                INNER JOIN consultation c ON o.`id_Consultation` = c.`id_Consultation`
                INNER JOIN medecin m ON o.`id_Médecin` = m.`id_Médecin`
                WHERE c.`id_Patient` = ?
                ORDER BY o.`Date_Ordonnance` DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_patient]);
        return $stmt->fetchAll();
    }
}

?>
