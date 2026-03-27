<?php
// AUTO-COMMENT: Fichier models\OrderDetail.php - logique PHP / vue.
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/BaseModel.php';

class OrderDetail extends BaseModel
{
    protected $table = 'order_details';

    public function addItem($orderId, $productId, $quantity, $price)
    {
 // IMPORTANT: requete preparee pour eviter les injections SQL.
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (order_id, product_id, quantity, price)
            VALUES (?, ?, ?, ?)
        ");
 // IMPORTANT: execute la requete SQL avec ses parametres.
        return $stmt->execute([(int) $orderId, (int) $productId, (int) $quantity, (int) $price]);
    }

    public function getByOrder($orderId)
    {
 // IMPORTANT: requete preparee pour eviter les injections SQL.
        $stmt = $this->db->prepare("
            SELECT
                od.id,
                od.order_id,
                od.product_id,
                od.quantity,
                od.price,
                p.name AS product_name,
                p.img AS product_image
            FROM {$this->table} od
            INNER JOIN products p ON p.id = od.product_id
            WHERE od.order_id = ?
            ORDER BY od.id ASC
        ");
 // IMPORTANT: execute la requete SQL avec ses parametres.
        $stmt->execute([(int) $orderId]);
        return $stmt->fetchAll();
    }
}
