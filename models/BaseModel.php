<?php
// AUTO-COMMENT: Fichier models\BaseModel.php - logique PHP / vue.
/**
 * BaseModel - Generic DB helpers for all models.
 */
abstract class BaseModel
{
    protected $db;
    protected $table;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findAll()
    {
 // IMPORTANT: execute une requete SQL directe en lecture/aggregation.
        $stmt = $this->db->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll();
    }

    public function find($id)
    {
 // IMPORTANT: requete preparee pour eviter les injections SQL.
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
 // IMPORTANT: execute la requete SQL avec ses parametres.
        $stmt->execute([(int) $id]);
        return $stmt->fetch();
    }

    public function delete($id)
    {
 // IMPORTANT: requete preparee pour eviter les injections SQL.
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
 // IMPORTANT: execute la requete SQL avec ses parametres.
        return $stmt->execute([(int) $id]);
    }
}
