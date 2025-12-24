<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/CrudInterface.php';

abstract class Model implements CrudInterface {
    protected $db;              // Connexion à la BD (accessible aux enfants)
    protected $table;           // Nom de la table (défini par chaque enfant)
    protected $primaryKey;      // Clé primaire (défini par chaque enfant)
    
    // CONSTRUCTEUR PARENT
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // MÉTHODE CRUD : CREATE (générique)
    public function create($data) {
        $columnNames = array_keys($data);
        $columns = implode(', ', array_map(function($k){ return "`$k`"; }, $columnNames));
        $placeholders = ':' . implode(', :', $columnNames);
        
        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        
        $stmt->execute();
        return $this->db->lastInsertId();
    }
    
    // MÉTHODE CRUD : READ ALL
    public function findAll() {
        $sql = "SELECT * FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // MÉTHODE CRUD : READ ONE
    public function findById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE `{$this->primaryKey}` = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // MÉTHODE CRUD : UPDATE (générique)
    public function update($id, $data) {
        $setClause = [];
        foreach (array_keys($data) as $key) {
            $setClause[] = "`$key` = :$key";
        }
        $setClause = implode(', ', $setClause);
        
        $sql = "UPDATE {$this->table} SET $setClause WHERE `{$this->primaryKey}` = :id";
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        $stmt->bindValue(':id', $id);
        
        return $stmt->execute();
    }
    
    // MÉTHODE CRUD : DELETE
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE `{$this->primaryKey}` = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}

?>
