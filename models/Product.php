<?php
// AUTO-COMMENT: Fichier models\Product.php - logique PHP / vue.
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/BaseModel.php';

class Product extends BaseModel
{
    protected $table = 'products';

    public function create($name, $price, $img)
    {
 // IMPORTANT: requete preparee pour eviter les injections SQL.
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (name, price, img)
            VALUES (?, ?, ?)
        ");
 // IMPORTANT: execute la requete SQL avec ses parametres.
        return $stmt->execute([$name, (int) $price, $img]);
    }

    public function updateProduct($id, $name, $price, $img)
    {
 // IMPORTANT: requete preparee pour eviter les injections SQL.
        $stmt = $this->db->prepare("
            UPDATE {$this->table}
            SET name = ?, price = ?, img = ?
            WHERE id = ?
        ");
 // IMPORTANT: execute la requete SQL avec ses parametres.
        return $stmt->execute([$name, (int) $price, $img, (int) $id]);
    }

    public function getAllWithPrice()
    {
 // IMPORTANT: execute une requete SQL directe en lecture/aggregation.
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function getByIds(array $ids)
    {
 // IMPORTANT: controle une condition critique de validation/securite.
        if (empty($ids)) {
            return [];
        }

        $cleanIds = array_values(array_unique(array_map('intval', $ids)));
        $placeholders = implode(',', array_fill(0, count($cleanIds), '?'));

 // IMPORTANT: requete preparee pour eviter les injections SQL.
        $stmt = $this->db->prepare("SELECT id, name, price, img FROM {$this->table} WHERE id IN ($placeholders)");
 // IMPORTANT: execute la requete SQL avec ses parametres.
        $stmt->execute($cleanIds);
        return $stmt->fetchAll();
    }
}
