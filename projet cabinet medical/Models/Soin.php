<?php

require_once __DIR__ . '/Model.php';

class Soin extends Model {
    private $id_soin;
    private $nom_soin;
    private $description;
    private $prix;
    private $id_consultation;
    
    public function __construct() {
        parent::__construct();
        $this->table = 'soin';
        $this->primaryKey = 'id_Soin';
    }
    
    // GETTERS & SETTERS
    public function getIdSoin() { return $this->id_soin; }
    public function setIdSoin($id) { $this->id_soin = $id; }
    public function getNomSoin() { return $this->nom_soin; }
    public function setNomSoin($nom) { $this->nom_soin = $nom; }
    public function getDescription() { return $this->description; }
    public function setDescription($desc) { $this->description = $desc; }
    public function getPrix() { return $this->prix; }
    public function setPrix($prix) { $this->prix = $prix; }
    public function getIdConsultation() { return $this->id_consultation; }
    public function setIdConsultation($id) { $this->id_consultation = $id; }
    
    public function createSoin() {
        $data = [
            'Nom_Soin' => $this->nom_soin,
            'Description' => $this->description,
            'Prix' => $this->prix,
            'id_Consultation' => $this->id_consultation
        ];
        return parent::create($data);
    }
    
    public function updateSoin($id) {
        $data = [
            'Nom_Soin' => $this->nom_soin,
            'Description' => $this->description,
            'Prix' => $this->prix,
            'id_Consultation' => $this->id_consultation
        ];
        return parent::update($id, $data);
    }

    public function findAll() {
        $sql = "SELECT 
                    `id_Soin` AS id_soin,
                    `Nom_Soin` AS nom_soin,
                    `Description` AS description,
                    `Prix` AS prix,
                    `id_Consultation` AS id_consultation
                FROM {$this->table}
                ORDER BY `Nom_Soin` ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $sql = "SELECT 
                    `id_Soin` AS id_soin,
                    `Nom_Soin` AS nom_soin,
                    `Description` AS description,
                    `Prix` AS prix,
                    `id_Consultation` AS id_consultation
                FROM {$this->table}
                WHERE `id_Soin` = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}

?>
