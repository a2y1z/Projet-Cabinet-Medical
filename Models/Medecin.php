<?php

require_once __DIR__ . '/Personne.php';

class Medecin extends Personne {
    private $id_medecin;
    private $specialite;
    private $matricule;
    private $mot_de_passe;
    
    public function __construct() {
        parent::__construct();
        $this->table = 'medecin';
        $this->primaryKey = 'id_Médecin';
    }
    
    // GETTERS SPÉCIFIQUES
    public function getIdMedecin() { return $this->id_medecin; }
    public function getSpecialite() { return $this->specialite; }
    public function getMatricule() { return $this->matricule; }
    
    // SETTERS SPÉCIFIQUES
    public function setIdMedecin($id) { $this->id_medecin = $id; }
    public function setSpecialite($spec) { $this->specialite = $spec; }
    public function setMatricule($mat) { $this->matricule = $mat; }
    public function setMotDePasse($mdp) { $this->mot_de_passe = password_hash($mdp, PASSWORD_DEFAULT); }
    
    public function createMedecin() {
        $data = [
            'Nom' => $this->nom,
            'Prénom' => $this->prenom,
            'Spécialité' => $this->specialite,
            'Téléphone' => $this->telephone,
            'Email' => $this->mail,
            'matricule' => $this->matricule,
            'mot_de_passe' => $this->mot_de_passe
        ];
        return parent::create($data);
    }
    
    public function updateMedecin($id) {
        $data = [
            'Nom' => $this->nom,
            'Prénom' => $this->prenom,
            'Spécialité' => $this->specialite,
            'Téléphone' => $this->telephone,
            'Email' => $this->mail
        ];
        return parent::update($id, $data);
    }

    public function findAll() {
        $sql = "SELECT 
                    `id_Médecin` AS id_medecin,
                    `Nom` AS nom,
                    `Prénom` AS prenom,
                    `Spécialité` AS specialite,
                    `Téléphone` AS telephone,
                    `Email` AS mail,
                    `matricule` AS matricule
                FROM {$this->table}
                ORDER BY `Nom` ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $sql = "SELECT 
                    `id_Médecin` AS id_medecin,
                    `Nom` AS nom,
                    `Prénom` AS prenom,
                    `Spécialité` AS specialite,
                    `Téléphone` AS telephone,
                    `Email` AS mail,
                    `matricule` AS matricule
                FROM {$this->table}
                WHERE `id_Médecin` = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function findByMatricule($matricule) {
        $matricule = is_string($matricule) ? trim($matricule) : $matricule;
        $sql1 = "SELECT * FROM {$this->table} WHERE TRIM(`matricule`) = ?";
        $stmt1 = $this->db->prepare($sql1);
        $stmt1->execute([$matricule]);
        $medecin = $stmt1->fetch();
        if (!$medecin) {
            $sql2 = "SELECT * FROM {$this->table} WHERE TRIM(`Matricule`) = ?";
            $stmt2 = $this->db->prepare($sql2);
            $stmt2->execute([$matricule]);
            $medecin = $stmt2->fetch();
        }
        return $medecin ?: null;
    }
    
    // MÉTHODE SPÉCIFIQUE : Login
    public function login($matricule, $password) {
        $matricule = is_string($matricule) ? trim($matricule) : $matricule;
        $password = is_string($password) ? trim($password) : $password;
        // Tentative 1: colonne 'matricule'
        $sql1 = "SELECT * FROM {$this->table} WHERE TRIM(`matricule`) = ?";
        $stmt = $this->db->prepare($sql1);
        $stmt->execute([$matricule]);
        $medecin = $stmt->fetch();
        // Tentative 2: colonne 'Matricule' (variation de casse)
        if (!$medecin) {
            $sql2 = "SELECT * FROM {$this->table} WHERE TRIM(`Matricule`) = ?";
            $stmt2 = $this->db->prepare($sql2);
            $stmt2->execute([$matricule]);
            $medecin = $stmt2->fetch();
        }
        if (!$medecin) {
            return false;
        }
        // Détermination du champ mot de passe existant
        $stored = null;
        $pwdField = null;
        if (array_key_exists('mot_de_passe', $medecin)) {
            $stored = $medecin['mot_de_passe'];
            $pwdField = 'mot_de_passe';
        } elseif (array_key_exists('Mot_de_passe', $medecin)) {
            $stored = $medecin['Mot_de_passe'];
            $pwdField = 'Mot_de_passe';
        } else {
            $stored = '';
            $pwdField = 'mot_de_passe';
        }
        $isHashed = is_string($stored) && (strpos($stored, '$2y$') === 0 || strpos($stored, '$argon2') === 0);
        if ($isHashed) {
            $storedNorm = is_string($stored) ? rtrim($stored) : $stored;
            if (password_verify($password, $storedNorm)) {
                return $medecin;
            }
            return false;
        }
        // Plaintext: vérifier égalité et migrer
        if ($password === $stored) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            // Mise à jour du champ existant; fallback sur 'mot_de_passe'
            $updateField = $pwdField ?: 'mot_de_passe';
            $sqlUp = "UPDATE {$this->table} SET `{$updateField}` = ? WHERE `matricule` = ? OR `Matricule` = ?";
            $up = $this->db->prepare($sqlUp);
            $up->execute([$newHash, $matricule, $matricule]);
            $medecin[$updateField] = $newHash;
            return $medecin;
        }
        return false;
    }
    
    public function updatePasswordByMatricule($matricule, $newHash, $field = 'mot_de_passe') {
        $sql = "UPDATE {$this->table} SET `{$field}` = ? WHERE `matricule` = ? OR `Matricule` = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$newHash, $matricule, $matricule]);
    }
}

?>
