<?php
// AUTO-COMMENT: Fichier controllers\OrderController.php - logique PHP / vue.
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/BaseController.php';
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/../models/Order.php';
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/../models/OrderDetail.php';
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/../models/Product.php';

class OrderController extends BaseController
{
    public function checkoutForm()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas connecte.
        $this->requireLogin('Connectez-vous pour passer une commande.');

        $cart = $this->getSession('cart') ?? [];
 // IMPORTANT: controle une condition critique de validation/securite.
        if (empty($cart)) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Votre panier est vide.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('cart'));
        }

 // IMPORTANT: rend la vue finale avec les donnees preparees.
        $this->render('order/checkout', [
            'title' => 'Validation commande - LA VIGNE',
        ]);
    }

    public function checkout()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas connecte.
        $this->requireLogin('Connectez-vous pour passer une commande.');

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('checkout'));
        }

        $adresse = trim($_POST['adresse'] ?? '');
        $precisom = trim($_POST['precisom'] ?? '');

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($adresse === '' || $precisom === '') {
 // IMPORTANT: rend la vue finale avec les donnees preparees.
            $this->render('order/checkout', [
                'title' => 'Validation commande - LA VIGNE',
                'error' => 'Veuillez renseigner tous les champs de livraison.',
                'old' => compact('adresse', 'precisom'),
            ]);
            return;
        }

        $cart = $this->getSession('cart') ?? [];
 // IMPORTANT: controle une condition critique de validation/securite.
        if (empty($cart)) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Votre panier est vide.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('cart'));
        }

        $productModel = new Product();
        $products = $productModel->getByIds(array_keys($cart));

 // IMPORTANT: controle une condition critique de validation/securite.
        if (empty($products)) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Aucun produit valide dans le panier.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('cart'));
        }

        $total = 0;
        $items = [];

        foreach ($products as $product) {
            $qty = (int) ($cart[$product['id']] ?? 0);
 // IMPORTANT: controle une condition critique de validation/securite.
            if ($qty <= 0) {
                continue;
            }

            $price = (int) $product['price'];
            $total += $price * $qty;

            $items[] = [
                'product_id' => (int) $product['id'],
                'quantity' => $qty,
                'price' => $price,
            ];
        }

 // IMPORTANT: controle une condition critique de validation/securite.
        if (empty($items)) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Votre panier est vide.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('cart'));
        }

        $user = $this->getSession('user');

        $orderModel = new Order();
        $orderId = $orderModel->create((int) $user['id'], $adresse, $precisom, $total);

 // IMPORTANT: controle une condition critique de validation/securite.
        if (!$orderId) {
 // IMPORTANT: rend la vue finale avec les donnees preparees.
            $this->render('order/checkout', [
                'title' => 'Validation commande - LA VIGNE',
                'error' => 'Erreur lors de l enregistrement de la commande.',
                'old' => compact('adresse', 'precisom'),
            ]);
            return;
        }

        $orderDetailModel = new OrderDetail();
        foreach ($items as $item) {
            $orderDetailModel->addItem($orderId, $item['product_id'], $item['quantity'], $item['price']);
        }

        $this->setSession('cart', []);

 // IMPORTANT: rend la vue finale avec les donnees preparees.
        $this->render('order/success', [
            'title' => 'Commande enregistree - LA VIGNE',
            'orderId' => $orderId,
        ]);
    }

    public function myOrders()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas connecte.
        $this->requireLogin('Connectez-vous pour voir vos commandes.');

        $user = $this->getSession('user');
        $orderModel = new Order();
        $orders = $orderModel->getByUser((int) $user['id']);

 // IMPORTANT: rend la vue finale avec les donnees preparees.
        $this->render('order/my_orders', [
            'title' => 'Mes commandes - LA VIGNE',
            'orders' => $orders,
        ]);
    }
}
