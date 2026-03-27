<?php
// AUTO-COMMENT: Fichier models\Comment.php - logique PHP / vue.
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/BaseModel.php';

class Comment extends BaseModel
{
    protected $table = 'commentaires';

    public function create($nom, $commentaire)
    {
 // IMPORTANT: requete preparee pour eviter les injections SQL.
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (nom, commentaire, created_at)
            VALUES (?, ?, NOW())
        ");
 // IMPORTANT: execute la requete SQL avec ses parametres.
        return $stmt->execute([$nom, $commentaire]);
    }

    public function getAllOrdered()
    {
 // IMPORTANT: execute une requete SQL directe en lecture/aggregation.
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
}
