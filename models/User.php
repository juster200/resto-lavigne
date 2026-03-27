<?php
// AUTO-COMMENT: Fichier models\User.php - logique PHP / vue.
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/BaseModel.php';

class User extends BaseModel
{
    protected $table = 'users';

    public function findByEmail($email)
    {
 // IMPORTANT: requete preparee pour eviter les injections SQL.
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = ?");
 // IMPORTANT: execute la requete SQL avec ses parametres.
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function create($nom, $prenom, $email, $telephone, $password, $role = 'client')
    {
 // IMPORTANT: hash le mot de passe avant stockage en base.
        $hash = password_hash($password, PASSWORD_DEFAULT);
 // IMPORTANT: requete preparee pour eviter les injections SQL.
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (nom, prenom, email, telephone, password, role)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
 // IMPORTANT: execute la requete SQL avec ses parametres.
        return $stmt->execute([$nom, $prenom, $email, $telephone, $hash, $role]);
    }

    public function authenticate($email, $password)
    {
        $user = $this->findByEmail($email);
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}
