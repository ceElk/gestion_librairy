<?php
namespace App\Entities;

class Emprunt
{
    private $id_emprunt;
    private $date_emprunt;
    private $date_retour_prevue;
    private $date_retour_effective;
    private $id_emprunteur;
    private $id_livre;

    public function setDateEmprunt()
    {
        $this->date_emprunt = date('Y-m-d');
        $this->date_retour_prevue = date('Y-m-d', strtotime('+21 days'));
    }
}
