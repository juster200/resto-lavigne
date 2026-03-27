<?php
// AUTO-COMMENT: Fichier controllers\ProductController.php - logique PHP / vue.
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/BaseController.php';
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/../models/Product.php';

class ProductController extends BaseController
{
    public function menu()
    {
        $productModel = new Product();
        $products = $productModel->getAllWithPrice();

 // IMPORTANT: rend la vue finale avec les donnees preparees.
        $this->render('product/menu', [
            'title' => 'Menu - LA VIGNE',
            'products' => $products,
        ]);
    }
}
