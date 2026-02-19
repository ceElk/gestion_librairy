<?php

namespace App\Controllers;

use App\Models\LivreModel;

class LivreController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = new LivreModel();
    }

    public function index()
    {
        $livres = $this->model->findAll();

        $this->render('livre/index', [
            'livres' => $livres,
            'title'  => 'Catalogue'
        ]);
    }

    public function create()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [
                'titre'  => trim($_POST['titre']),
                'auteur' => trim($_POST['auteur']),
                'isbn'   => trim($_POST['isbn']),
                'annee'  => (int) $_POST['annee']
            ];

            $this->model->create($data);

            header('Location: ' . BASE_URL . '/?controller=livre&action=index');
            exit;
        }

        $this->render('livre/create', [
            'title' => 'Ajouter un livre'
        ]);
    }

    public function edit($id)
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [
                'titre'  => trim($_POST['titre']),
                'auteur' => trim($_POST['auteur']),
                'isbn'   => trim($_POST['isbn']),
                'annee'  => (int) $_POST['annee']
            ];

            $this->model->update($id, $data);

            header('Location: ' . BASE_URL . '/?controller=livre&action=index');
            exit;
        }

        $livre = $this->model->findById($id);

        $this->render('livre/edit', [
            'livre' => $livre,
            'title' => 'Modifier un livre'
        ]);
    }

    public function delete($id)
    {
        $this->requireAdmin();

        $this->model->delete($id);

        header('Location: ' . BASE_URL . '/?controller=livre&action=index');
        exit;
    }
}
