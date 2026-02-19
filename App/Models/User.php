<?php
namespace App\Models;

use App\Core\DbConnect;

class User extends DbConnect
{
    public function findByEmail(string $email)
    {
        $sql = "SELECT * FROM emprunteur WHERE email = :email";

        return $this->fetch($sql, [
            ':email' => $email
        ]);
    }
    public function create(string $nom, string $prenom, string $email, string $password, string $role = 'user'): bool
    {
        $sql = "INSERT INTO emprunteur
                (nom, prenom, email, mot_de_passe, role, date_inscription)
                VALUES
                (:nom, :prenom, :email, :password, :role, NOW())";
    
        return $this->execute($sql, [
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':password' => $password,
            ':role' => $role
        ]);
    }
    public function findAll()
{
    $sql = "SELECT * FROM emprunteur ORDER BY id_emprunteur DESC";
    return $this->fetchAll($sql);
}

public function findAllWithEmprunts()
{
    $sql = "SELECT 
                u.id_emprunteur,
                u.nom,
                u.prenom,
                u.email,
                e.id_emprunt,
                e.date_emprunt,
                e.date_retour_effective,
                l.titre
            FROM emprunteur u
            LEFT JOIN emprunt e ON u.id_emprunteur = e.id_emprunteur
            LEFT JOIN livre l ON e.id_livre = l.id_livre
            ORDER BY u.nom";

    return $this->fetchAll($sql);
}
/*** compter le nombre d'user et d'emprunt: */
public function countUsers()
{
    $sql = "SELECT COUNT(*) as total FROM emprunteur";
    return $this->fetch($sql)->total ?? 0;
}

/* creer admin user*/

public function createAdmin($data)
{
    $sql = "INSERT INTO emprunteur 
            (nom, prenom, email, mot_de_passe, role, date_inscription)
            VALUES (:nom, :prenom, :email, :password, :role, NOW())";

    return $this->execute($sql, [
        ':nom' => $data['nom'],
        ':prenom' => $data['prenom'],
        ':email' => $data['email'],
        ':password' => $data['mot_de_passe'],
        ':role' => $data['role']
    ]);
}
public function updateUser($id, $data)
{
    $sql = "UPDATE emprunteur
            SET nom = :nom,
                prenom = :prenom,
                email = :email,
                role = :role
            WHERE id_emprunteur = :id";

    return $this->execute($sql, [
        ':nom' => $data['nom'],
        ':prenom' => $data['prenom'],
        ':email' => $data['email'],
        ':role' => $data['role'],
        ':id' => $id
    ]);
}
public function findById($id)
{
    $sql = "SELECT * FROM emprunteur WHERE id_emprunteur = :id";
    return $this->fetch($sql, [':id' => $id]);
}

public function delete($id)
{
    $sql = "DELETE FROM emprunteur 
            WHERE id_emprunteur = :id";

    return $this->execute($sql, [
        ':id' => $id
    ]);
}

    
}

