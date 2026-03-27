<?php
// AUTO-COMMENT: Fichier controllers\BaseController.php - logique PHP / vue.
/**
 * BaseController - Shared helpers for all controllers.
 */
abstract class BaseController
{
    protected function startSession()
    {
 // IMPORTANT: controle une condition critique de validation/securite.
        if (session_status() === PHP_SESSION_NONE) {
 // IMPORTANT: demarre la session pour gerer connexion, panier et messages flash.
            session_start();
        }
    }

    protected function getSession($key)
    {
        $this->startSession();
        return $_SESSION[$key] ?? null;
    }

    protected function setSession($key, $value)
    {
        $this->startSession();
        $_SESSION[$key] = $value;
    }

    protected function destroySession()
    {
        $this->startSession();
        $_SESSION = [];
 // IMPORTANT: controle une condition critique de validation/securite.
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    protected function isLoggedIn()
    {
        return $this->getSession('user') !== null;
    }

    protected function isAdmin()
    {
        $user = $this->getSession('user');
        return $user && ($user['role'] ?? '') === 'admin';
    }

    protected function requireLogin($message = 'Veuillez vous connecter pour continuer.')
    {
 // IMPORTANT: controle une condition critique de validation/securite.
        if (!$this->isLoggedIn()) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', $message);
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('login'));
        }
    }

    protected function requireAdmin()
    {
 // IMPORTANT: controle une condition critique de validation/securite.
        if (!$this->isAdmin()) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Acces reserve a l administrateur.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('index'));
        }
    }

    protected function redirect($url)
    {
 // IMPORTANT: envoie une redirection HTTP au navigateur.
        header('Location: ' . $url);
        exit;
    }

    protected function setFlash($type, $message)
    {
        $this->startSession();
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    protected function pullFlash()
    {
        $this->startSession();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }

    protected function render($view, $data = [])
    {
        $this->startSession();

        $title = $data['title'] ?? 'LA VIGNE - Restaurant';
        $currentUser = $this->getSession('user');
        $cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
        $flash = $this->pullFlash();
        $backgroundImage = $this->resolveBackgroundImage();
        $currentAction = $_GET['action'] ?? 'index';

        extract($data, EXTR_SKIP);

        ob_start();
        require BASE_PATH . '/views/' . $view . '.php';
        $content = ob_get_clean();

        require BASE_PATH . '/views/layouts/main.php';
    }

    private function resolveBackgroundImage()
    {
        $images = available_asset_images();
 // IMPORTANT: controle une condition critique de validation/securite.
        if (!empty($images)) {
            return asset_url($images[0]);
        }
        return asset_url('assets/image-placeholder.svg');
    }
}
