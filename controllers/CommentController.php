<?php
// AUTO-COMMENT: Fichier controllers\CommentController.php - logique PHP / vue.
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/BaseController.php';
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/../models/Comment.php';

class CommentController extends BaseController
{
    public function about()
    {
        $commentModel = new Comment();
        $comments = $commentModel->getAllOrdered();

 // IMPORTANT: rend la vue finale avec les donnees preparees.
        $this->render('about', [
            'title' => 'A propos - LA VIGNE',
            'comments' => $comments,
        ]);
    }

    public function addComment()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas connecte.
        $this->requireLogin('Connectez-vous pour laisser un commentaire.');

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('about'));
        }

        $commentaire = trim($_POST['commentaire'] ?? '');
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($commentaire === '') {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Le commentaire est obligatoire.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('about'));
        }

        $user = $this->getSession('user');
        $nom = trim(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? ''));
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($nom === '') {
            $nom = 'Client';
        }

        $commentModel = new Comment();
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($commentModel->create($nom, $commentaire)) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('success', 'Commentaire ajoute.');
        } else {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Erreur lors de l ajout du commentaire.');
        }

 // IMPORTANT: redirection immediate pour terminer le flux courant.
        $this->redirect(route_url('about'));
    }
}
