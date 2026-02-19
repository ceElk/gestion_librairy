<?php

namespace App\Controllers;

use App\Models\EmpruntModel;

class EmpruntController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = new EmpruntModel();
    }

    public function create($idLivre)
    {
        $this->requireLogin();

        $idUser = $_SESSION['user']['id'];

        // Vérifier nombre d’emprunts actifs
        $count = $this->model->countActiveByUser($idUser);

        if ($count->total >= 3) {
            $this->setFlash('error', "Vous avez déjà 3 livres empruntés.");
            $this->redirect('livre', 'index');
        }

        $this->model->create($idUser, $idLivre);

        $this->setFlash('success', "Livre emprunté pour 3 semaines !");
        $this->redirect('livre', 'index');
    }

    public function myBooks()
{
    $this->requireLogin();

    $idUser = $_SESSION['user']['id'];

    $emprunts = $this->model->findByUser($idUser);

    $this->render('emprunt/myBooks', [
        'emprunts' => $emprunts
    ]);
}
public function returnBook($id)
{
    $this->requireLogin();

    $this->model->returnBook($id);

    $this->setFlash('success', "Livre rendu !");
    $this->redirect('emprunt', 'myBooks');
}


}
