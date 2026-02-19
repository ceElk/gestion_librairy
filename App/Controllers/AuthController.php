<?php

namespace App\Controllers;


use App\Models\User;

class AuthController extends Controller
{
   public function login()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $userModel = new \App\Models\User();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user->mot_de_passe)) {

            $_SESSION['user'] = [
                'id'     => $user->id_emprunteur,
                'nom'    => $user->nom,
                'prenom' => $user->prenom,
                'role'   => $user->role
            ];
            

            header('Location: index.php?controller=home&action=index');
            exit;
        }

        $error = "Email ou mot de passe incorrect.";
    }

    $this->render('auth/login', [
        'error' => $error ?? null
    ]);
}


    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nom = trim($_POST['nom']);
            $prenom = trim($_POST['prenom']);
            $email = trim($_POST['email']);
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $userModel = new User();
            $userModel->create($nom, $prenom, $email, $password);

            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        $this->render('auth/register');
    }


    public function logout()
    {
        // Supprime toutes les données de session
        $_SESSION = [];
    
        // Détruit la session
        session_destroy();
    
        // Redirection propre vers l'accueil
        header('Location: index.php?controller=home&action=index');
        exit;
    }
    
}
