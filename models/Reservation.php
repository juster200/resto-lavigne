<?php
// AUTO-COMMENT: Fichier models\Reservation.php - logique PHP / vue.
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/BaseModel.php';

class Reservation extends BaseModel
{
    protected $table = 'reservations';

    public function create($userId, $type, $place, $occasion, $jours, $heure)
    {
 // IMPORTANT: requete preparee pour eviter les injections SQL.
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (user_id, type_r, place, occasion, jours, heure, status)
            VALUES (?, ?, ?, ?, ?, ?, 'en_attente')
        ");

 // IMPORTANT: execute la requete SQL avec ses parametres.
        return $stmt->execute([(int) $userId, $type, (int) $place, $occasion, $jours, $heure]);
    }

    public function checkAvailability($jours, $heure, $type, $placesDemandees, $capaciteMax = null)
    {
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($capaciteMax === null) {
            $capaciteMax = ($type === 'VIP') ? 20 : 50;
        }

 // IMPORTANT: requete preparee pour eviter les injections SQL.
        $stmt = $this->db->prepare("
            SELECT COALESCE(SUM(place), 0) AS total_places
            FROM {$this->table}
            WHERE jours = ? AND heure = ? AND type_r = ? AND status <> 'rejetee'
        ");
 // IMPORTANT: execute la requete SQL avec ses parametres.
        $stmt->execute([$jours, $heure, $type]);
        $row = $stmt->fetch();

        $totalPlaces = (int) ($row['total_places'] ?? 0);
        return ($totalPlaces + (int) $placesDemandees) <= $capaciteMax;
    }

    public function getByUser($userId)
    {
 // IMPORTANT: requete preparee pour eviter les injections SQL.
        $stmt = $this->db->prepare("
            SELECT id, type_r, place, occasion, jours, heure, status, created_at
            FROM {$this->table}
            WHERE user_id = ?
            ORDER BY jours DESC, heure DESC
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
                r.id,
                r.user_id,
                r.type_r,
                r.place,
                r.occasion,
                r.jours,
                r.heure,
                r.status,
                r.created_at,
                u.nom,
                u.prenom,
                u.email,
                u.telephone
            FROM {$this->table} r
            INNER JOIN users u ON u.id = r.user_id
            ORDER BY r.jours DESC, r.heure DESC
        ");
        return $stmt->fetchAll();
    }

    public function updateReservation($id, $type, $place, $occasion, $jours, $heure, $status)
    {
 // IMPORTANT: requete preparee pour eviter les injections SQL.
        $stmt = $this->db->prepare("
            UPDATE {$this->table}
            SET type_r = ?, place = ?, occasion = ?, jours = ?, heure = ?, status = ?
            WHERE id = ?
        ");

 // IMPORTANT: execute la requete SQL avec ses parametres.
        return $stmt->execute([$type, (int) $place, $occasion, $jours, $heure, $status, (int) $id]);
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
                COUNT(*) AS total_reservations,
                SUM(CASE WHEN status = 'en_attente' THEN 1 ELSE 0 END) AS pending_reservations,
                SUM(CASE WHEN status = 'validee' THEN 1 ELSE 0 END) AS validated_reservations,
                SUM(CASE WHEN status = 'rejetee' THEN 1 ELSE 0 END) AS rejected_reservations
            FROM {$this->table}
        ");
        return $stmt->fetch() ?: [];
    }
}
