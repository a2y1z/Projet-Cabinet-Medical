<?php

require_once __DIR__ . '/Model.php';

class Paiement extends Model {
    private $id_paiement;
    private $id_facture;
    private $montant_paye;
    private $date_paiement;
    private $mode_paiement;
    private $id_rendez_vous;
    
    public function __construct() {
        parent::__construct();
        $this->table = 'paiement';
        $this->primaryKey = 'id_paiement';
    }
    
    // GETTERS
    public function getIdPaiement() { return $this->id_paiement; }
    public function getIdFacture() { return $this->id_facture; }
    public function getMontantPaye() { return $this->montant_paye; }
    public function getDatePaiement() { return $this->date_paiement; }
    public function getModePaiement() { return $this->mode_paiement; }
    
    // SETTERS
    public function setIdPaiement($id) { $this->id_paiement = $id; }
    public function setIdFacture($id) { $this->id_facture = $id; }
    public function setMontantPaye($montant) { $this->montant_paye = $montant; }
    public function setDatePaiement($date) { $this->date_paiement = $date; }
    public function setModePaiement($mode) { $this->mode_paiement = $mode; }
    public function setIdRendezVous($id) { $this->id_rendez_vous = $id; }
    
    // CREATE
    public function createPaiement() {
        $data = [
            'id_facture' => $this->id_facture,
            'montant' => $this->montant_paye,
            'date_paiement' => $this->date_paiement,
            'moyen_paiement' => $this->mode_paiement,
            'id_rendez_vous' => $this->id_rendez_vous
        ];
        return parent::create($data);
    }
    
    // UPDATE
    public function updatePaiement($id) {
        $data = [
            'id_facture' => $this->id_facture,
            'montant' => $this->montant_paye,
            'date_paiement' => $this->date_paiement,
            'moyen_paiement' => $this->mode_paiement,
            'id_rendez_vous' => $this->id_rendez_vous
        ];
        return parent::update($id, $data);
    }
    
    // POLYMORPHISME : findAll() avec JOIN (Optionnel, pour afficher les détails de la facture/patient si besoin)
    public function findAll() {
        // Pour l'instant on garde le standard, mais on pourrait joindre avec Facture
        return parent::findAll();
    }
    
    public function findByMedecin($id_medecin) {
        $sql = "SELECT 
                    p.`id_paiement` AS id_paiement,
                    p.`date_paiement` AS date_paiement,
                    p.`montant` AS montant,
                    p.`moyen_paiement` AS moyen_paiement,
                    p.`montant` AS montant_paye,
                    p.`moyen_paiement` AS mode_paiement,
                    rv.`id_Rendez_vous` AS id_rendez_vous,
                    rv.`Date` AS date_rendez_vous,
                    rv.`Heure` AS heure,
                    m.`Nom` AS medecin_nom,
                    m.`Prénom` AS medecin_prenom,
                    pt.`Nom` AS patient_nom,
                    pt.`Prénom` AS patient_prenom
                FROM paiement p
                INNER JOIN rendez_vous rv ON p.`id_rendez_vous` = rv.`id_Rendez_vous`
                INNER JOIN medecin m ON rv.`id_Médecin` = m.`id_Médecin`
                INNER JOIN patient pt ON rv.`id_Patient` = pt.`id_Patient`
                WHERE rv.`id_Médecin` = ?
                ORDER BY p.`date_paiement` DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_medecin]);
        return $stmt->fetchAll();
    }
}

?>
