<?php
namespace App\Entities;

class Emprunteur
{
    private $id_emprunteur;
    private $nom;
    private $prenom;
    private $email;
    private $mot_de_passe;
    private $role;

    public function getIdEmprunteur()
    {
        return $this->id_emprunteur;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function setPassword($password)
    {
        $this->mot_de_passe = password_hash($password, PASSWORD_DEFAULT);
    }

    public function verifyPassword($password)
    {
        return password_verify($password, $this->mot_de_passe);
    }
}
