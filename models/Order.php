<?php
// AUTO-COMMENT: Fichier models\Order.php - logique PHP / vue.
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/BaseModel.php';

class Order extends BaseModel
{
    protected $table = 'orders';

    public function create($userId, $adresse, $precisom, $total)
    {
 // IMPORTANT: requete preparee pour eviter les injections SQL.
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (user_id, adresse, precisom, total, status, created_at)
            VALUES (?, ?, ?, ?, 'en_attente', NOW())
        ");

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($stmt->execute([(int) $userId, $adresse, $precisom, (int) $total])) {
 // IMPORTANT: recupere l identifiant de la ligne inseree.
            return (int) $this->db->lastInsertId();
        }

        return false;
    }

    public function getByUser($userId)
    {
 // IMPORTANT: requete preparee pour eviter les injections SQL.
        $stmt = $this->db->prepare("
            SELECT id, adresse, precisom, total, status, created_at
            FROM {$this->table}
            WHERE user_id = ?
            ORDER BY created_at DESC
        ");
 // IMPORTANT: execute la requete SQL avec ses parametres.
        $stmt->execute([(int) $userId]);
        return $stmt->fetchAll();
    }

    public function getAllWithUsers()
    {
 // IMPORTANT: execute une requete SQL directe en lecture/aggregation.
        $stmt = $this->db->query("
            SELECT
                o.id,
                o.user_id,
                o.adresse,
                o.precisom,
                o.total,
                o.status,
                o.created_at,
                u.nom,
                u.prenom,
                u.email,
                u.telephone
            FROM {$this->table} o
            INNER JOIN users u ON u.id = o.user_id
            ORDER BY o.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    public function updateOrder($id, $adresse, $precisom, $status)
    {
 // IMPORTANT: requete preparee pour eviter les injections SQL.
        $stmt = $this->db->prepare("
            UPDATE {$this->table}
            SET adresse = ?, precisom = ?, status = ?
            WHERE id = ?
        ");
 // IMPORTANT: execute la requete SQL avec ses parametres.
        return $stmt->execute([$adresse, $precisom, $status, (int) $id]);
    }

    public function updateStatus($id, $status)
    {
 // IMPORTANT: requete preparee pour eviter les injections SQL.
        $stmt = $this->db->prepare("UPDATE {$this->table} SET status = ? WHERE id = ?");
 // IMPORTANT: execute la requete SQL avec ses parametres.
        return $stmt->execute([$status, (int) $id]);
    }

    public function getStats()
    {
 // IMPORTANT: execute une requete SQL directe en lecture/aggregation.
        $stmt = $this->db->query("
            SELECT
                COUNT(*) AS total_orders,
                SUM(CASE WHEN status = 'en_attente' THEN 1 ELSE 0 END) AS pending_orders,
                SUM(CASE WHEN status = 'validee' THEN 1 ELSE 0 END) AS validated_orders,
                SUM(CASE WHEN status = 'rejetee' THEN 1 ELSE 0 END) AS rejected_orders,
                COALESCE(SUM(total), 0) AS amount_total
            FROM {$this->table}
        ");
        return $stmt->fetch() ?: [];
    }
}
