<?php
namespace App\Models;

use App\Core\DbConnect;

class LivreModel extends DbConnect
{
    public function findAll()
    {
        return $this->fetchAll(
            "SELECT l.*,
                CASE 
                    WHEN e.id_livre IS NULL THEN 'disponible'
                    ELSE 'emprunte'
                END AS statut
             FROM livre l
             LEFT JOIN emprunt e 
                ON l.id_livre = e.id_livre
                AND e.date_retour_effective IS NULL"
        );
    }
    
    public function create($data)
    {
        return $this->execute(
            "INSERT INTO livre (titre,auteur,isbn,annee_publication)
             VALUES (:titre,:auteur,:isbn,:annee)",
            [
                ':titre'=>$data['titre'],
                ':auteur'=>$data['auteur'],
                ':isbn'=>$data['isbn'],
                ':annee'=>$data['annee']
            ]
        );
    }

    public function update($id,$data)
    {
        return $this->execute(
            "UPDATE livre SET
             titre=:titre,
             auteur=:auteur,
             isbn=:isbn,
             annee_publication=:annee
             WHERE id_livre=:id",
            [
                ':titre'=>$data['titre'],
                ':auteur'=>$data['auteur'],
                ':isbn'=>$data['isbn'],
                ':annee'=>$data['annee'],
                ':id'=>$id
            ]
        );
    }

    public function delete($id)
    {
        return $this->execute(
            "DELETE FROM livre WHERE id_livre=:id",
            [':id'=>$id]
        );
    }
    public function findById($id)
{
    return $this->fetch(
        "SELECT * FROM livre WHERE id_livre = :id",
        [':id' => $id]
    );
}

public function countLivres()
{
    $sql = "SELECT COUNT(*) as total FROM livre";
    return $this->fetch($sql)->total ?? 0;
}

}
