<?php

namespace App\Controllers;

use App\Controllers\Controller;

class HomeController extends Controller
{
    /**
     * Page d'accueil
     */
    public function index(): void
    {
        $this->render('home/index', [
            'title' => 'Accueil - Plateforme Formations',
            'page' => 'accueil'
        ]);
    }

    
    /**
     * Redirection vers la connexion
     */
    public function connexion(): void
    {
        $this->redirect('auth', 'login');
    }

    /**
     * Redirection vers l'inscription
     */
    public function inscription(): void
    {
        $this->redirect('auth', 'register');
    }

    /**
     * Page À propos
     */
    public function about(): void
    {
        $this->render('home/about', [
            'title' => 'À propos',
            'page' => 'about'
        ]);
    }

    /**
     * Page Contact
     */
    public function contact()
    {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
    
            $nom = trim($_POST['nom']);
            $email = trim($_POST['email']);
            $message = trim($_POST['message']);
    
            if($nom && $email && $message) {
                $success = "Message envoyé avec succès.";
            } else {
                $error = "Veuillez remplir tous les champs.";
            }
        }
    
        $this->render('home/contact', [
            'success' => $success ?? null,
            'error' => $error ?? null,
            'title' => 'Contact'
        ]);
    }
    
}
