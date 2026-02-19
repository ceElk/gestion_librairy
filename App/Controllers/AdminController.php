<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\EmpruntModel;
use App\Models\ContactModel;

class AdminController extends Controller
{
    /**
     * Dashboard principal admin
     */
    public function index()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: index.php');
            exit;
        }
    
        $userModel = new \App\Models\User();
        $empruntModel = new \App\Models\EmpruntModel();
        $livreModel = new \App\Models\LivreModel();
    
        $stats = [
            'total_users' => $userModel->countUsers(),
            'total_emprunts' => $empruntModel->countActiveEmprunts(),
            'total_livres' => $livreModel->countLivres(),
            'messages_non_lus' => 0 // on fera après pour contact
        ];
    
        $this->render('admin/index', [
            'title' => 'Dashboard Admin',
            'stats' => $stats
        ]);
    }
    
    

 
    /**
     * Gestion emprunts
     */
    public function emprunts()
    {
        $this->checkAdmin();

        $model = new EmpruntModel();
        $emprunts = method_exists($model, 'findAll')
            ? $model->findAll()
            : [];

        $this->render('admin/emprunts', [
            'emprunts' => $emprunts,
            'title' => 'Gestion emprunts'
        ]);
    }

    /**
     * Messages contact admin
     */
    public function messages()
    {
        $this->checkAdmin();

        if (class_exists(ContactModel::class)) {
            $model = new ContactModel();
            $messages = method_exists($model, 'findAll')
                ? $model->findAll()
                : [];
        } else {
            $messages = [];
        }

        $this->render('admin/messages', [
            'messages' => $messages,
            'title' => 'Messages contact'
        ]);
    }

    /**
     * Sécurité admin interne
     */
    private function checkAdmin()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: index.php');
            exit;
        }
    }

    public function users()
{
    $this->checkAdmin();

    $model = new \App\Models\User();
    $users = $model->findAllWithEmprunts();

    $this->render('admin/users', [
        'users' => $users,
        'title' => 'Gestion utilisateurs'
    ]);
}

public function deleteEmprunt($id)
{
    $this->checkAdmin();

    $model = new \App\Models\EmpruntModel();
    $model->delete($id);

    header('Location: ?controller=admin&action=emprunts');
    exit;
}
public function editEmprunt($id)
{
    $this->checkAdmin();

    $model = new \App\Models\EmpruntModel();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $data = [
            'date_emprunt' => $_POST['date_emprunt'],
            'date_retour_prevue' => $_POST['date_retour_prevue'],
            'date_retour_effective' => $_POST['date_retour_effective']
        ];

        $model->update($id, $data);

        header('Location: ?controller=admin&action=emprunts');
        exit;
    }

    $emprunt = $model->findById($id);

    $this->render('admin/editEmprunt', [
        'emprunt' => $emprunt,
        'title' => 'Modifier emprunt'
    ]);
}

/** ajout utilisateur */


public function addUser()
{
    $this->checkAdmin();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $model = new \App\Models\User();

        $model->createAdmin([
            'nom' => $_POST['nom'],
            'prenom' => $_POST['prenom'],
            'email' => $_POST['email'],
            'mot_de_passe' => password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT),
            'role' => $_POST['role']
        ]);

        header('Location: ?controller=admin&action=users');
        exit;
    }

    $this->render('admin/addUser', [
        'title' => 'Ajouter utilisateur'
    ]);
}
public function editUser($id)
{
    $this->checkAdmin();

    $model = new \App\Models\User();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $data = [
            'nom' => $_POST['nom'],
            'prenom' => $_POST['prenom'],
            'email' => $_POST['email'],
            'role' => $_POST['role']
        ];

        $model->updateUser($id, $data);

        header('Location: ?controller=admin&action=users');
        exit;
    }

    $user = $model->findById($id);

    $this->render('admin/editUser', [
        'user' => $user,
        'title' => 'Modifier utilisateur'
    ]);
}
public function deleteUser($id)
{
    $this->checkAdmin();

    $model = new \App\Models\User();
    $model->delete($id);

    header('Location: ?controller=admin&action=users');
    exit;
}

}

