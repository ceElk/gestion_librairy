<?php

namespace App\Models;

use App\Core\DbConnect;

class EmpruntModel extends DbConnect
{
    // Compter le nombre d'emprunts actifs d’un utilisateur
    public function countActiveByUser($idUser)
    {
        return $this->fetch(
            "SELECT COUNT(*) as total 
             FROM emprunt 
             WHERE id_emprunteur = :id 
             AND date_retour_effective IS NULL",
            [':id' => $idUser]
        );
    }

    // Créer un emprunt
    public function create($idUser, $idLivre)
    {
        return $this->execute(
            "INSERT INTO emprunt 
             (date_emprunt, date_retour_prevue, id_emprunteur, id_livre)
             VALUES (CURDATE(), DATE_ADD(CURDATE(), INTERVAL 21 DAY), :user, :livre)",
            [
                ':user' => $idUser,
                ':livre' => $idLivre
            ]
        );
    }
    public function findByUser($idUser)
    {
        return $this->fetchAll(
            "SELECT e.id_emprunt,
                    l.titre,
                    e.date_emprunt,
                    e.date_retour_prevue
             FROM emprunt e
             JOIN livre l ON e.id_livre = l.id_livre
             WHERE e.id_emprunteur = :id
             AND e.date_retour_effective IS NULL",
            [':id' => $idUser]
        );
    }
    
public function returnBook($idEmprunt)
{
    return $this->execute(
        "UPDATE emprunt 
         SET date_retour_effective = CURDATE()
         WHERE id_emprunt = :id",
        [':id' => $idEmprunt]
    );
}

public function findAll()
{
    $sql = "SELECT e.*, 
                   u.nom, 
                   u.prenom, 
                   l.titre
            FROM emprunt e
            JOIN emprunteur u ON e.id_emprunteur = u.id_emprunteur
            JOIN livre l ON e.id_livre = l.id_livre
            ORDER BY e.date_emprunt DESC";

    return $this->fetchAll($sql);
}
public function findAllWithUsers()
{
    $sql = "SELECT 
                e.id_emprunt,
                e.date_emprunt,
                e.date_retour_prevue,
                e.date_retour_effective,
                u.nom,
                u.prenom,
                l.titre
            FROM emprunt e
            JOIN emprunteur u ON e.id_emprunteur = u.id_emprunteur
            JOIN livre l ON e.id_livre = l.id_livre
            ORDER BY e.date_emprunt DESC";

    return $this->fetchAll($sql);
}
public function delete($id)
{
    $sql = "DELETE FROM emprunt WHERE id_emprunt = :id";

    return $this->execute($sql, [
        ':id' => $id
    ]);
}
public function update($id, $data)
{
    $sql = "UPDATE emprunt
            SET date_emprunt = :date_emprunt,
                date_retour_prevue = :date_retour_prevue,
                date_retour_effective = :date_retour_effective
            WHERE id_emprunt = :id";

    return $this->execute($sql, [
        ':id' => $id,
        ':date_emprunt' => $data['date_emprunt'],
        ':date_retour_prevue' => $data['date_retour_prevue'],
        ':date_retour_effective' => $data['date_retour_effective']
    ]);
}
public function findById($id)
{
    $sql = "SELECT 
                e.*,
                u.nom,
                u.prenom,
                l.titre,
                l.auteur
            FROM emprunt e
            JOIN emprunteur u ON e.id_emprunteur = u.id_emprunteur
            JOIN livre l ON e.id_livre = l.id_livre
            WHERE e.id_emprunt = :id";

    return $this->fetch($sql, [':id' => $id]);
}
public function countActiveEmprunts()
{
    $sql = "SELECT COUNT(*) as total 
            FROM emprunt 
            WHERE date_retour_effective IS NULL";
    
    return $this->fetch($sql)->total ?? 0;
}


}
