<?php
// AUTO-COMMENT: Fichier controllers\HomeController.php - logique PHP / vue.
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/BaseController.php';

class HomeController extends BaseController
{
    public function index()
    {
 // IMPORTANT: rend la vue finale avec les donnees preparees.
        $this->render('home', [
            'title' => 'Accueil - LA VIGNE',
        ]);
    }
}
