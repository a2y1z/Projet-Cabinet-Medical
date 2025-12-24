<?php

require_once __DIR__ . '/Model.php';

abstract class Personne extends Model {
    protected $nom;
    protected $prenom;
    protected $telephone;
    protected $mail;
    
    public function __construct() {
        parent::__construct();
    }
    
    // GETTERS COMMUNS
    public function getNom() { return $this->nom; }
    public function getPrenom() { return $this->prenom; }
    public function getTelephone() { return $this->telephone; }
    public function getMail() { return $this->mail; }
    
    // SETTERS COMMUNS
    public function setNom($nom) { $this->nom = $nom; }
    public function setPrenom($prenom) { $this->prenom = $prenom; }
    public function setTelephone($tel) { $this->telephone = $tel; }
    public function setMail($mail) { $this->mail = $mail; }
}

?>