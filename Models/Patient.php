<?php

require_once __DIR__ . '/Personne.php';

class Patient extends Personne {
    // Attributs spécifiques
    private $id_patient;
    private $date_de_naissance;
    private $sex;
    private $adresse;
    
    // CONSTRUCTEUR - Appelle le constructeur parent
    public function __construct() {
        parent::__construct();
        $this->table = 'patient';
        $this->primaryKey = 'id_Patient';
    }
    
    // GETTERS SPÉCIFIQUES
    public function getIdPatient() { return $this->id_patient; }
    public function getDateDeNaissance() { return $this->date_de_naissance; }
    public function getSex() { return $this->sex; }
    public function getAdresse() { return $this->adresse; }
    
    // SETTERS SPÉCIFIQUES
    public function setIdPatient($id) { $this->id_patient = $id; }
    public function setDateDeNaissance($date) { $this->date_de_naissance = $date; }
    public function setSex($sex) { $this->sex = $sex; }
    public function setAdresse($adresse) { $this->adresse = $adresse; }
    
    // MÉTHODE CREATE SIMPLIFIÉE (utilise celle du parent)
    public function createPatient() {
        $data = [
            'Nom' => $this->nom,
            'Prénom' => $this->prenom,
            'Date_de_naissance' => $this->date_de_naissance,
            'Adresse' => $this->adresse,
            'Téléphone' => $this->telephone,
            'Email' => $this->mail
        ];
        return parent::create($data);
    }
    
    // MÉTHODE UPDATE SIMPLIFIÉE (utilise celle du parent)
    public function updatePatient($id) {
        $data = [
            'Nom' => $this->nom,
            'Prénom' => $this->prenom,
            'Date_de_naissance' => $this->date_de_naissance,
            'Adresse' => $this->adresse,
            'Téléphone' => $this->telephone,
            'Email' => $this->mail
        ];
        return parent::update($id, $data);
    }

    public function findAll() {
        $sql = "SELECT 
                    `id_Patient` AS id_patient,
                    `Nom` AS nom,
                    `Prénom` AS prenom,
                    `Date_de_naissance` AS date_de_naissance,
                    `Adresse` AS adresse,
                    `Téléphone` AS telephone,
                    `Email` AS mail
                FROM {$this->table}
                ORDER BY `Nom` ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $sql = "SELECT 
                    `id_Patient` AS id_patient,
                    `Nom` AS nom,
                    `Prénom` AS prenom,
                    `Date_de_naissance` AS date_de_naissance,
                    `Adresse` AS adresse,
                    `Téléphone` AS telephone,
                    `Email` AS mail
                FROM {$this->table}
                WHERE `id_Patient` = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function findByEmail($email) {
        $sql = "SELECT 
                    `id_Patient` AS id_patient,
                    `Nom` AS nom,
                    `Prénom` AS prenom,
                    `Date_de_naissance` AS date_de_naissance,
                    `Adresse` AS adresse,
                    `Téléphone` AS telephone,
                    `Email` AS mail
                FROM {$this->table}
                WHERE `Email` = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
    
    public function findByNameAndEmail($nom, $email) {
        $sql = "SELECT 
                    `id_Patient` AS id_patient,
                    `Nom` AS nom,
                    `Prénom` AS prenom,
                    `Date_de_naissance` AS date_de_naissance,
                    `Adresse` AS adresse,
                    `Téléphone` AS telephone,
                    `Email` AS mail
                FROM {$this->table}
                WHERE `Nom` = ? AND `Email` = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$nom, $email]);
        return $stmt->fetch();
    }
    
    
    
    // Les méthodes findAll(), findById(), delete() sont héritées de Model via Personne
}

?>
