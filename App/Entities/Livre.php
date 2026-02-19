<?php
namespace App\Entities;

class Livre
{
    private $id_livre;
    private $titre;
    private $auteur;
    private $isbn;
    private $annee_publication;

    public function getIdLivre()
    {
        return $this->id_livre;
    }

    public function getTitre()
    {
        return $this->titre;
    }

    public function setTitre($titre)
    {
        $this->titre = $titre;
    }

    public function getAuteur()
    {
        return $this->auteur;
    }

    public function setAuteur($auteur)
    {
        $this->auteur = $auteur;
    }

    public function getIsbn()
    {
        return $this->isbn;
    }

    public function setIsbn($isbn)
    {
        $this->isbn = $isbn;
    }

    public function getAnneePublication()
    {
        return $this->annee_publication;
    }

    public function setAnneePublication($annee)
    {
        $this->annee_publication = $annee;
    }
}
