<?php
// AUTO-COMMENT: Fichier controllers\AuthController.php - logique PHP / vue.
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/BaseController.php';
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/../models/User.php';

class AuthController extends BaseController
{
    public function registerForm()
    {
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($this->isLoggedIn()) {
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('index'));
        }

 // IMPORTANT: rend la vue finale avec les donnees preparees.
        $this->render('auth/register', [
            'title' => 'Inscription - LA VIGNE',
        ]);
    }

    public function register()
    {
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('register'));
        }

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($nom === '' || $prenom === '' || $email === '' || $telephone === '' || $password === '' || $confirm === '') {
 // IMPORTANT: rend la vue finale avec les donnees preparees.
            $this->render('auth/register', [
                'title' => 'Inscription - LA VIGNE',
                'error' => 'Tous les champs sont obligatoires.',
                'old' => compact('nom', 'prenom', 'email', 'telephone'),
            ]);
            return;
        }

 // IMPORTANT: controle une condition critique de validation/securite.
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
 // IMPORTANT: rend la vue finale avec les donnees preparees.
            $this->render('auth/register', [
                'title' => 'Inscription - LA VIGNE',
                'error' => 'Adresse email invalide.',
                'old' => compact('nom', 'prenom', 'email', 'telephone'),
            ]);
            return;
        }

 // IMPORTANT: controle une condition critique de validation/securite.
        if (strlen($password) < 6) {
 // IMPORTANT: rend la vue finale avec les donnees preparees.
            $this->render('auth/register', [
                'title' => 'Inscription - LA VIGNE',
                'error' => 'Le mot de passe doit contenir au moins 6 caracteres.',
                'old' => compact('nom', 'prenom', 'email', 'telephone'),
            ]);
            return;
        }

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($password !== $confirm) {
 // IMPORTANT: rend la vue finale avec les donnees preparees.
            $this->render('auth/register', [
                'title' => 'Inscription - LA VIGNE',
                'error' => 'Les mots de passe ne correspondent pas.',
                'old' => compact('nom', 'prenom', 'email', 'telephone'),
            ]);
            return;
        }

        $userModel = new User();
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($userModel->findByEmail($email)) {
 // IMPORTANT: rend la vue finale avec les donnees preparees.
            $this->render('auth/register', [
                'title' => 'Inscription - LA VIGNE',
                'error' => 'Cet email est deja utilise.',
                'old' => compact('nom', 'prenom', 'email', 'telephone'),
            ]);
            return;
        }

 // IMPORTANT: controle une condition critique de validation/securite.
        if (!$userModel->create($nom, $prenom, $email, $telephone, $password)) {
 // IMPORTANT: rend la vue finale avec les donnees preparees.
            $this->render('auth/register', [
                'title' => 'Inscription - LA VIGNE',
                'error' => 'Erreur lors de l inscription.',
                'old' => compact('nom', 'prenom', 'email', 'telephone'),
            ]);
            return;
        }

        $user = $userModel->findByEmail($email);
        $this->setSession('user', $user);
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
        $this->setFlash('success', 'Inscription reussie. Bienvenue !');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
        $this->redirect(route_url('index'));
    }

    public function loginForm()
    {
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($this->isLoggedIn()) {
            $user = $this->getSession('user');
 // IMPORTANT: controle une condition critique de validation/securite.
            if (($user['role'] ?? '') === 'admin') {
 // IMPORTANT: redirection immediate pour terminer le flux courant.
                $this->redirect(route_url('admin'));
            }
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('index'));
        }

 // IMPORTANT: rend la vue finale avec les donnees preparees.
        $this->render('auth/login', [
            'title' => 'Connexion - LA VIGNE',
        ]);
    }

    public function login()
    {
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('login'));
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($email === '' || $password === '') {
 // IMPORTANT: rend la vue finale avec les donnees preparees.
            $this->render('auth/login', [
                'title' => 'Connexion - LA VIGNE',
                'error' => 'Veuillez remplir tous les champs.',
                'old' => ['email' => $email],
            ]);
            return;
        }

        $userModel = new User();
        $user = $userModel->authenticate($email, $password);

 // IMPORTANT: controle une condition critique de validation/securite.
        if (!$user) {
 // IMPORTANT: rend la vue finale avec les donnees preparees.
            $this->render('auth/login', [
                'title' => 'Connexion - LA VIGNE',
                'error' => 'Email ou mot de passe incorrect.',
                'old' => ['email' => $email],
            ]);
            return;
        }

        $this->setSession('user', $user);
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
        $this->setFlash('success', 'Connexion reussie.');

 // IMPORTANT: controle une condition critique de validation/securite.
        if (($user['role'] ?? '') === 'admin') {
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

 // IMPORTANT: redirection immediate pour terminer le flux courant.
        $this->redirect(route_url('index'));
    }

    public function logout()
    {
        $this->destroySession();
 // IMPORTANT: redirection immediate pour terminer le flux courant.
        $this->redirect(route_url('index'));
    }
}
