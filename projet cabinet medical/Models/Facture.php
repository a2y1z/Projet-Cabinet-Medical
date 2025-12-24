<?php

require_once __DIR__ . '/Model.php';

class Facture extends Model {
    private $id_facture;
    private $id_consultation;
    private $date_facture;
    private $montant_total;
    private $statut;
    
    public function __construct() {
        parent::__construct();
        $this->table = 'facture';
        $this->primaryKey = 'id_Facture';
    }
    
    // GETTERS & SETTERS
    public function getIdFacture() { return $this->id_facture; }
    public function setIdFacture($id) { $this->id_facture = $id; }
    public function getIdConsultation() { return $this->id_consultation; }
    public function setIdConsultation($id) { $this->id_consultation = $id; }
    public function getDateFacture() { return $this->date_facture; }
    public function setDateFacture($date) { $this->date_facture = $date; }
    public function getMontantTotal() { return $this->montant_total; }
    public function setMontantTotal($montant) { $this->montant_total = $montant; }
    public function getStatut() { return $this->statut; }
    public function setStatut($statut) { $this->statut = $statut; }
    
    public function createFacture() {
        $data = [
            'id_Consultation' => $this->id_consultation,
            'Date_Facture' => $this->date_facture,
            'Montant_Total' => $this->montant_total,
            'Statut' => $this->statut
        ];
        return parent::create($data);
    }
    
    public function updateFacture($id) {
        $data = [
            'id_Consultation' => $this->id_consultation,
            'Date_Facture' => $this->date_facture,
            'Montant_Total' => $this->montant_total,
            'Statut' => $this->statut
        ];
        return parent::update($id, $data);
    }

    public function findAll() {
        $sql = "SELECT 
                    `id_Facture` AS id_facture,
                    `Date_Facture` AS date_facture,
                    `Montant_Total` AS montant_total,
                    `Statut` AS statut,
                    `id_Consultation` AS id_consultation
                FROM {$this->table}
                ORDER BY `Date_Facture` DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $sql = "SELECT 
                    `id_Facture` AS id_facture,
                    `Date_Facture` AS date_facture,
                    `Montant_Total` AS montant_total,
                    `Statut` AS statut,
                    `id_Consultation` AS id_consultation
                FROM {$this->table}
                WHERE `id_Facture` = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function findByPatient($id_patient) {
        $sql = "SELECT 
                    f.`id_Facture` AS id_facture,
                    f.`Date_Facture` AS date_facture,
                    f.`Montant_Total` AS montant_total,
                    f.`Statut` AS statut,
                    f.`id_Consultation` AS id_consultation
                FROM {$this->table} f
                INNER JOIN consultation c ON f.`id_Consultation` = c.`id_Consultation`
                WHERE c.`id_Patient` = ?
                ORDER BY f.`Date_Facture` DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_patient]);
        return $stmt->fetchAll();
    }
}

?>
