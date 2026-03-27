<?php
// AUTO-COMMENT: Fichier controllers\CartController.php - logique PHP / vue.
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/BaseController.php';
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/../models/Cart.php';
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/../models/Product.php';

class CartController extends BaseController
{
    private $cartModel;

    public function __construct()
    {
        $this->cartModel = new Cart();
    }

    public function show()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas connecte.
        $this->requireLogin('Connectez-vous pour consulter votre panier.');

        $cart = $this->cartModel->getContents();
        $items = [];
        $total = 0;

 // IMPORTANT: controle une condition critique de validation/securite.
        if (!empty($cart)) {
            $productModel = new Product();
            $products = $productModel->getByIds(array_keys($cart));

            foreach ($products as $product) {
                $qty = (int) ($cart[$product['id']] ?? 0);
 // IMPORTANT: controle une condition critique de validation/securite.
                if ($qty <= 0) {
                    continue;
                }

                $subtotal = ((int) $product['price']) * $qty;
                $items[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ];
                $total += $subtotal;
            }
        }

 // IMPORTANT: rend la vue finale avec les donnees preparees.
        $this->render('cart/show', [
            'title' => 'Mon panier - LA VIGNE',
            'items' => $items,
            'total' => $total,
        ]);
    }

    public function add()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas connecte.
        $this->requireLogin('Connectez-vous pour commander.');

        $productId = (int) ($_GET['id'] ?? 0);
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($productId <= 0) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Produit invalide.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('menu'));
        }

        $productModel = new Product();
        $product = $productModel->find($productId);

 // IMPORTANT: controle une condition critique de validation/securite.
        if (!$product) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Produit introuvable.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('menu'));
        }

        $this->cartModel->add($productId);
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
        $this->setFlash('success', 'Produit ajoute au panier.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
        $this->redirect(route_url('cart'));
    }

    public function remove()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas connecte.
        $this->requireLogin();

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('cart'));
        }

        $productId = (int) ($_POST['id'] ?? 0);
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($productId > 0) {
            $this->cartModel->remove($productId);
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('success', 'Article supprime du panier.');
        }

 // IMPORTANT: redirection immediate pour terminer le flux courant.
        $this->redirect(route_url('cart'));
    }

    public function update()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas connecte.
        $this->requireLogin();

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = (int) ($_POST['id'] ?? 0);
            $quantity = (int) ($_POST['quantity'] ?? 0);

 // IMPORTANT: controle une condition critique de validation/securite.
            if ($productId > 0) {
                $this->cartModel->updateQuantity($productId, $quantity);
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
                $this->setFlash('success', 'Panier mis a jour.');
            }
        }

 // IMPORTANT: redirection immediate pour terminer le flux courant.
        $this->redirect(route_url('cart'));
    }

    public function clear()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas connecte.
        $this->requireLogin();

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('cart'));
        }

        $this->cartModel->clear();
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
        $this->setFlash('success', 'Panier vide.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
        $this->redirect(route_url('cart'));
    }
}
